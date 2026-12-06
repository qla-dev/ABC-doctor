<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\MarkSkill;
use App\Models\User;
use App\Models\Workflow;
use App\Services\StarterWorkflows;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AccountPrivacyTest extends TestCase
{
    public function test_store_pages_are_public_and_localized(): void
    {
        $this->get('/privacy')->assertOk()->assertSee('Politika privatnosti');
        $this->get('/terms?lang=en')->assertOk()->assertSee('Terms of use');
        $this->get('/support?lang=de')->assertOk()->assertSee('info@qla.dev');
        $this->get('/delete-account?lang=en')->assertOk()->assertSee('Email an account deletion request');
        $this->get('/privacy?lang[]=en')->assertOk()->assertSee('Politika privatnosti');

        foreach (['ba' => 'bs', 'en' => 'en', 'de' => 'de'] as $path => $language) {
            foreach (['', '/support', '/privacy', '/terms', '/delete-account'] as $page) {
                $this->get("/{$path}{$page}?lang=invalid")
                    ->assertOk()
                    ->assertSee('lang="'.$language.'"', false)
                    ->assertSee(route('landing.localized', ['locale' => $path]), false);
            }
        }

        $this->get('/en/support')->assertSee('specialist physicians')->assertSee('MarkAI');
        $this->get('/de/privacy')->assertSee('klinischer Erfahrung')->assertSee('OpenRouter');
        $this->get('/ba/privacy')->assertSee('tim licenciranih ljekara specijalista');
        $this->get('/fr/support')->assertNotFound();
    }

    public function test_account_deletion_requires_confirmation_and_only_removes_the_signed_in_account(): void
    {
        $connection = DB::connection();
        if ($connection->getDriverName() !== 'sqlite' || $connection->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Only in-memory SQLite is permitted.');
        }
        $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
        Http::preventStrayRequests();
        Http::fake(['https://appleid.apple.com/auth/revoke' => Http::response()]);
        config(['services.apple.sign_in_client_secret' => 'test-client-secret']);

        $user = User::factory()->create(['apple_id' => 'apple-user']);
        $user->forceFill(['apple_refresh_token' => 'refresh-fixture'])->save();
        $other = User::factory()->create();
        $skill = MarkSkill::firstOrFail();
        $conversation = Conversation::create(['user_id' => $user->id, 'mark_skill_id' => $skill->id, 'modality' => 'text']);
        $unrelated = Conversation::create(['user_id' => $other->id, 'mark_skill_id' => $skill->id, 'modality' => 'text']);
        $message = $conversation->messages()->create(['role' => 'user', 'body' => 'Test', 'modality' => 'text', 'sent_at' => now()]);
        app(StarterWorkflows::class)->import();
        $workflow = Workflow::firstOrFail();
        $attempt = $conversation->attempt()->create(['user_id' => $user->id, 'workflow_id' => $workflow->id, 'snapshot' => []]);
        $event = $attempt->events()->create(['event_key' => 'privacy-test', 'kind' => 'note', 'payload' => []]);
        $token = $user->createToken('privacy-test');
        $otherToken = $other->createToken('other');

        $this->deleteJson('/api/auth/account', ['confirm' => true])->assertUnauthorized();
        $this->withToken($token->plainTextToken)->deleteJson('/api/auth/account')->assertUnprocessable();
        $this->withToken($token->plainTextToken)->deleteJson('/api/auth/account', ['confirm' => true, 'user_id' => $other->id])
            ->assertOk()->assertJsonPath('data.apple_revoke_manually', false);

        foreach (['users' => $user->id, 'conversations' => $conversation->id, 'messages' => $message->id,
            'practice_attempts' => $attempt->id, 'practice_events' => $event->id, 'personal_access_tokens' => $token->accessToken->id] as $table => $id) {
            $this->assertDatabaseMissing($table, ['id' => $id]);
        }
        $this->assertDatabaseHas('users', ['id' => $other->id]);
        $this->assertDatabaseHas('conversations', ['id' => $unrelated->id]);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $otherToken->accessToken->id]);
        Http::assertSent(fn ($request) => $request->url() === 'https://appleid.apple.com/auth/revoke' && $request['token'] === 'refresh-fixture');
    }
}
