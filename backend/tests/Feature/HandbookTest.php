<?php

namespace Tests\Feature;

use App\Filament\Resources\HandbookTopicResource\Pages\ManageRecords;
use App\Models\HandbookField;
use App\Models\HandbookTopic;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class HandbookTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDriverName() !== 'sqlite' || DB::connection()->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Only in-memory SQLite tests allowed.');
        }

        $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
    }

    public function test_catalog_imports_articles_and_honors_publication(): void
    {
        $this->getJson('/api/handbook')->assertUnauthorized();
        $this->actingAs(User::factory()->create(), 'sanctum');
        HandbookTopic::where('slug', 'ami')->update(['created_at' => now()->addDay()]);
        HandbookTopic::where('slug', 'pneumonia')->update(['created_at' => now()->addHours(12)]);

        $catalog = $this->getJson('/api/handbook')->assertOk()
            ->assertJsonCount(40, 'data.fields')->assertJsonCount(8, 'data.topics')
            ->assertJsonCount(5, 'data.latestTopicIds')->assertJsonPath('data.latestTopicIds.0', 'ami')
            ->assertJsonPath('data.latestTopicIds.1', 'pneumonia')->json('data');
        $manifest = json_decode(file_get_contents(resource_path('handbook-catalog.json')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame(array_column($manifest['fields'], 'icon', 'id'), array_column($catalog['fields'], 'icon', 'id'));
        $articles = collect($catalog['topics'])->keyBy('id');
        foreach ($manifest['topics'] as $entry) {
            $article = $articles->get($entry['id']);
            $this->assertSame($entry['title'], $article['title']);
            $this->assertSame($entry['field'], $article['fieldId']);
            $this->assertSame($entry['content'], array_intersect_key($article, $entry['content']));
        }

        HandbookField::where('slug', 'cardiology')->update(['published' => false]);
        HandbookTopic::where('slug', 'asthma')->update(['published' => false]);
        HandbookTopic::where('slug', 'pneumonia')->update(['title' => 'Updated pneumonia title']);

        $this->getJson('/api/handbook')->assertOk()->assertJsonCount(39, 'data.fields')
            ->assertJsonCount(5, 'data.topics')->assertJsonPath('data.latestTopicIds.0', 'pneumonia')
            ->assertJsonMissing(['id' => 'ami'])
            ->assertJsonMissing(['id' => 'asthma'])->assertJsonFragment(['title' => 'Updated pneumonia title']);
    }

    public function test_admin_can_open_the_handbook_resources(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/fields')->assertOk()->assertSee('Cardiology');
        $this->get('/admin/topics')->assertOk()->assertSee('Acute Myocardial Infarction');

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $topic = HandbookTopic::where('slug', 'ami')->firstOrFail();
        Livewire::test(ManageRecords::class)->mountTableAction('edit', $topic)
            ->set('mountedActions.0.data.content.overview', 'Updated handbook overview.')
            ->callMountedAction()->assertHasNoErrors();

        $this->assertSame('Updated handbook overview.', $topic->fresh()->content['overview']);
        $this->assertSame($topic->content['treatment'], $topic->fresh()->content['treatment']);
    }

    public function test_chat_quiz_persists_one_question_per_turn_and_retries_invalid_output(): void
    {
        config(['services.openrouter.key' => 'test']);
        $this->actingAs(User::factory()->create(['messages_balance' => 2]), 'sanctum');
        $first = ['question' => 'First question?', 'options' => ['A1', 'B1', 'C1', 'D1'], 'correctIndex' => 1, 'explanation' => 'First explanation.'];
        $second = ['question' => 'Second question?', 'options' => ['A2', 'B2', 'C2', 'D2'], 'correctIndex' => 2, 'explanation' => 'Second explanation.'];
        $completion = fn (string $content) => ['choices' => [['message' => ['content' => $content]]]];
        Http::fake(['*/chat/completions' => Http::sequence()
            ->push($completion(json_encode($first)))
            ->push($completion('invalid quiz response'))
            ->push($completion(json_encode($second)))]);

        $conversation = $this->postJson('/api/conversations', [
            'skill' => 'study_buddy', 'modality' => 'text', 'context' => 'handbook-quiz:ami',
        ])->assertCreated()->assertJsonCount(0, 'data.messages')->json('data.id');

        $firstTurn = ['conversation_id' => $conversation, 'body' => 'Quiz me', 'client_turn_id' => (string) Str::uuid(), 'quiz_question' => true];
        $this->assertEquals($first, $this->postJson('/api/messages', $firstTurn)->assertCreated()->json('data.reply.meta.quiz'));
        $this->assertEquals($first, $this->postJson('/api/messages', $firstTurn)->assertCreated()->json('data.reply.meta.quiz'));

        $nextTurn = array_replace($firstTurn, ['body' => 'Next question', 'client_turn_id' => (string) Str::uuid()]);
        $this->postJson('/api/messages', $nextTurn)->assertStatus(503);
        $this->getJson('/api/conversations/'.$conversation)->assertJsonCount(2, 'data.messages');
        $this->assertEquals($second, $this->postJson('/api/messages', $nextTurn)->assertCreated()->json('data.reply.meta.quiz'));
        $this->getJson('/api/conversations/'.$conversation)->assertJsonCount(4, 'data.messages');
        Http::assertSentCount(3);
        Http::assertSent(fn ($request) => str_contains($request['messages'][1]['content'], 'First question?'));
    }

    public function test_generated_study_history_filters_formats_and_excludes_empty_threads(): void
    {
        config(['services.openrouter.key' => 'test']);
        $this->actingAs(User::factory()->create(['messages_balance' => 14]), 'sanctum');
        $items = [
            'multiple' => ['question' => 'Choose one.', 'options' => ['One', 'Two', 'Three', 'Four'], 'correctIndex' => 0, 'explanation' => 'First explanation.'],
            'truefalse' => ['question' => 'True or false?', 'correctIndex' => 1, 'explanation' => 'Second explanation.'],
            'open' => ['question' => 'Explain this.', 'answer' => 'Sample answer.'],
            'flashcards' => ['question' => 'Recall this.', 'answer' => 'Back of card.'],
        ];
        $responses = Http::sequence();
        foreach ($items as $item) {
            $responses->push(['choices' => [['message' => ['content' => json_encode($item)]]]]);
        }
        for ($index = 2; $index <= 11; $index++) {
            $item = ['question' => "Question {$index}?"] + $items['multiple'];
            $responses->push(['choices' => [['message' => ['content' => json_encode($item)]]]]);
        }
        Http::fake(['*/chat/completions' => $responses]);

        $start = fn ($kind) => $this->postJson('/api/conversations', [
            'skill' => 'study_buddy', 'modality' => 'text', 'context' => "handbook-study:{$kind}:ami",
        ])->assertCreated()->assertJsonCount(0, 'data.messages')->json('data.id');
        $start('flashcards');
        $saved = [];
        foreach ($items as $kind => $item) {
            $id = $saved[$kind] = $start($kind);
            $this->postJson('/api/messages', ['conversation_id' => $id, 'body' => 'Generate one', 'quiz_question' => true])->assertCreated();
            $this->getJson('/api/conversations/'.$id)->assertOk()->assertJsonPath('data.messages.1.meta.quiz.question', $item['question']);
        }
        foreach ($saved as $kind => $id) {
            $this->getJson('/api/conversations?study_kind='.$kind)->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $id);
        }
        $this->getJson('/api/conversations?study_in_progress=1')->assertOk()->assertJsonCount(4, 'data')
            ->assertJsonPath('data.0.study_item_count', 1);

        $next = fn () => $this->postJson('/api/messages', ['conversation_id' => $saved['multiple'], 'body' => 'Next', 'quiz_question' => true])->assertCreated();
        for ($index = 2; $index <= 10; $index++) {
            $next();
        }
        $this->getJson('/api/conversations?study_in_progress=1')->assertOk()->assertJsonCount(3, 'data')
            ->assertJsonMissing(['id' => $saved['multiple']]);
        $next()->assertJsonPath('data.reply.meta.quiz.question', 'Question 11?');
        $this->getJson('/api/conversations?study_kind=multiple')->assertOk()->assertJsonPath('data.0.study_item_count', 11);

        $this->actingAs(User::factory()->create(), 'sanctum');
        $this->getJson('/api/conversations?study_kind=flashcards')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/conversations?study_in_progress=1')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_custom_study_uses_the_saved_format_order_and_offers_missed_question_review(): void
    {
        config(['services.openrouter.key' => 'test']);
        $this->actingAs(User::factory()->create(['messages_balance' => 4]), 'sanctum');
        $responses = Http::sequence();
        foreach ([
            ['question' => 'True or false?', 'correctIndex' => 0, 'explanation' => 'Why it is true.'],
            ['question' => 'Recall this.', 'answer' => 'Back of card.'],
            ['question' => 'Explain this.', 'answer' => 'Sample answer.'],
            ['question' => 'Choose one.', 'options' => ['One', 'Two', 'Three', 'Four'], 'correctIndex' => 0, 'explanation' => 'Why this option.'],
        ] as $item) {
            $responses->push(['choices' => [['message' => ['content' => json_encode($item)]]]]);
        }
        Http::fake(['*/chat/completions' => $responses]);
        $thread = $this->postJson('/api/conversations', [
            'skill' => 'study_buddy', 'modality' => 'text', 'context' => 'test-study:custom:topics:ami,asthma:tfom',
        ])->assertCreated()->json('data.id');
        $generate = fn () => $this->postJson('/api/messages', [
            'conversation_id' => $thread, 'body' => 'Next', 'quiz_question' => true,
        ])->assertCreated();
        $first = $generate()->assertJsonPath('data.reply.meta.quiz.kind', 'truefalse');
        $missed = $first->json('data.reply.id');
        $second = $generate()->assertJsonPath('data.reply.meta.quiz.kind', 'flashcards');
        $this->assertEqualsCanonicalizing(['ami', 'asthma'], [$first->json('data.reply.meta.study_topic'), $second->json('data.reply.meta.study_topic')]);
        $generate()->assertJsonPath('data.reply.meta.quiz.kind', 'open');
        $this->getJson('/api/conversations?study_in_progress=1')->assertOk()->assertJsonPath('data.0.study_item_count', 3);
        $generate()->assertJsonPath('data.reply.meta.quiz.options.0', 'One');
        $this->getJson('/api/conversations?study_in_progress=1')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/conversations?study_kind=flashcards')->assertOk()->assertJsonCount(0, 'data');
        $this->postJson('/api/learning/missed-questions', ['message_ids' => [$missed]])->assertOk()
            ->assertJsonPath('data.0.explanation', 'Why it is true.');
        $this->actingAs(User::factory()->create(), 'sanctum');
        $this->postJson('/api/learning/missed-questions', ['message_ids' => [$missed]])->assertOk()->assertJsonCount(0, 'data');
    }
}
