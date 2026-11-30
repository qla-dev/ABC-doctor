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

        $catalog = $this->getJson('/api/handbook')->assertOk()
            ->assertJsonCount(40, 'data.fields')->assertJsonCount(8, 'data.topics')->json('data');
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
            ->assertJsonCount(5, 'data.topics')->assertJsonMissing(['id' => 'ami'])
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
        $this->actingAs(User::factory()->create(), 'sanctum');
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
}
