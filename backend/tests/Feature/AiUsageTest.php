<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AiUsage;
use App\Services\MarkTranscription;
use App\Services\OpenRouterClient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiUsageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDriverName() !== 'sqlite' || DB::connection()->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Only in-memory SQLite tests allowed.');
        }

        $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
        Http::preventStrayRequests();
    }

    public function test_text_and_file_transcription_record_costs_from_the_provider_response(): void
    {
        config(['services.openrouter.key' => 'test', 'services.openai.key' => 'test']);
        Http::fake([
            'openrouter.ai/*' => Http::response([
                'id' => 'generation-test',
                'model' => 'actual/model',
                'choices' => [['message' => ['content' => 'Reply']]],
                'usage' => ['cost' => .0025, 'prompt_tokens' => 110, 'completion_tokens' => 20],
            ]),
            'api.openai.com/*' => Http::response([
                'text' => 'Transcript',
                'usage' => ['input_tokens' => 120, 'output_tokens' => 50, 'input_token_details' => ['audio_tokens' => 120]],
            ]),
        ]);

        app(OpenRouterClient::class)->chat([], 'requested/model');
        $this->assertSame('Transcript', app(MarkTranscription::class)->transcribe('audio bytes', 'wav'));

        $this->assertDatabaseHas('ai_usage_events', ['model' => 'actual/model', 'kind' => 'text', 'cost_usd' => .0025]);
        $this->assertDatabaseHas('ai_usage_events', ['model' => 'gpt-4o-transcribe', 'kind' => 'transcription', 'cost_usd' => .00122]);
    }

    public function test_voice_usage_is_bound_to_the_session_owner_and_counts_retries_once(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $payload = [
            'token' => AiUsage::sessionToken($owner->id, 'gpt-realtime-2.1', 'gpt-4o-transcribe'),
            'kind' => 'realtime',
            'id' => 'resp_fixture',
            'usage' => [
                'input_tokens' => 3000,
                'output_tokens' => 1000,
                'input_token_details' => [
                    'text_tokens' => 2000, 'audio_tokens' => 1000, 'cached_tokens' => 500,
                    'cached_tokens_details' => ['text_tokens' => 500],
                ],
                'output_token_details' => ['text_tokens' => 200, 'audio_tokens' => 800],
            ],
        ];

        $this->actingAs($other, 'sanctum')->postJson('/api/mark/realtime/usage', $payload)->assertForbidden();
        $this->actingAs($owner, 'sanctum')->postJson('/api/mark/realtime/usage', $payload)->assertOk();
        $this->postJson('/api/mark/realtime/usage', $payload)->assertOk();
        $this->postJson('/api/mark/realtime/usage', array_replace($payload, ['usage' => ['seconds' => 40]]))->assertUnprocessable();

        $this->assertDatabaseCount('ai_usage_events', 1);
        $this->assertDatabaseHas('ai_usage_events', ['model' => 'gpt-realtime-2.1', 'kind' => 'realtime', 'cost_usd' => .0942]);
    }

    public function test_dashboard_shows_model_spend_to_admins_only(): void
    {
        AiUsage::text('text-1', 'gemini/example', ['cost' => .25]);
        AiUsage::voice('transcription', 'voice-1', 'gpt-live-transcribe', ['seconds' => 60]);
        AiUsage::voice('realtime', 'voice-2', 'unknown-model', ['input_tokens' => 20, 'output_tokens' => 10]);

        $this->actingAs(User::factory()->create())->get('/admin/ai-usage')->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin/ai-usage')
            ->assertOk()
            ->assertSee('gemini/example')
            ->assertSee('gpt-live-transcribe')
            ->assertSee('$0.2500')
            ->assertSee('$0.0170')
            ->assertSee('1 without cost');
    }

    public function test_connected_duration_charges_each_started_minute_only_once(): void
    {
        $owner = User::factory()->create(['voice_minutes_balance' => 2]);
        $other = User::factory()->create();
        $token = AiUsage::sessionToken($owner->id, 'gpt-realtime-2.1', 'gpt-4o-transcribe');
        $endpoint = '/api/mark/realtime/duration';

        $this->actingAs($other, 'sanctum')->postJson($endpoint, ['token' => $token, 'seconds' => 1])->assertForbidden();
        $this->actingAs($owner, 'sanctum')->postJson($endpoint, ['token' => $token, 'seconds' => 61])->assertUnprocessable();
        $this->postJson($endpoint, ['token' => $token, 'seconds' => 1])->assertOk()->assertJsonPath('data.voice_minutes', 1);

        $this->travel(121)->seconds();
        foreach ([60 => 1, 61 => 0, 121 => 0, 15 => 0] as $seconds => $remaining) {
            $this->postJson($endpoint, compact('token', 'seconds'))->assertOk()->assertJsonPath('data.voice_minutes', $remaining);
        }

        $this->assertSame(0, $owner->fresh()->voice_minutes_balance);
        $this->assertDatabaseCount('voice_credit_sessions', 1);
        $this->assertDatabaseHas('voice_credit_sessions', ['user_id' => $owner->id, 'charged_minutes' => 2]);
    }
}
