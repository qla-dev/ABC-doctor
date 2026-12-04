<?php

namespace Tests\Feature;

use App\Filament\Resources\TriageScenarioResource\Pages\ManageRecords;
use App\Models\TriageScenario;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class TriageScenarioTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDriverName() !== 'sqlite' || DB::connection()->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Only in-memory SQLite tests allowed.');
        }

        $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
    }

    public function test_authenticated_catalog_preserves_imported_scenarios_and_hides_unpublished_entries(): void
    {
        $this->getJson('/api/triage/scenarios')->assertUnauthorized();
        $this->actingAs(User::factory()->create(), 'sanctum');

        $fixture = json_decode(file_get_contents(resource_path('triage-scenarios.json')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame($fixture, $this->getJson('/api/triage/scenarios')->assertOk()->json('data'));

        TriageScenario::where('slug', $fixture[0]['id'])->update(['published' => false]);
        $this->getJson('/api/triage/scenarios')->assertOk()->assertJsonCount(count($fixture) - 1, 'data')
            ->assertJsonMissing(['id' => $fixture[0]['id']]);
    }

    public function test_admin_edits_are_returned_by_the_catalog(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        $this->get('/admin/triage-scenarios')->assertOk()->assertSee('Chest Pain');
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $scenario = TriageScenario::where('slug', 'triage_chest_pain')->firstOrFail();
        $form = Livewire::test(ManageRecords::class)->mountTableAction('edit', $scenario);
        $flagsPath = 'mountedActions.0.data.red_flags';
        $flagKey = array_key_first($form->get($flagsPath));
        $form->set("$flagsPath.$flagKey.warning", 'Updated red flag explanation.')
            ->callMountedAction()->assertHasNoErrors();

        $this->actingAs($admin, 'sanctum');
        $this->getJson('/api/triage/scenarios')->assertOk()
            ->assertJsonPath('data.0.redFlags.0.warning', 'Updated red flag explanation.')
            ->assertJsonPath('data.0.basicQuestions', $scenario->basic_questions);
    }
}
