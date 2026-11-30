<?php

namespace Tests\Feature;

use App\Filament\Resources\HandbookTopicResource\Pages\ManageRecords;
use App\Models\HandbookField;
use App\Models\HandbookTopic;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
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
}
