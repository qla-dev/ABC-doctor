<?php

namespace App\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

final class AiUsage
{
    public static function text(string $id, string $model, array $usage): void
    {
        self::record(
            'openrouter', 'text', $id, $model,
            $usage['prompt_tokens'] ?? null,
            $usage['completion_tokens'] ?? null,
            null,
            isset($usage['cost']) && is_numeric($usage['cost']) ? (float) $usage['cost'] : null,
        );
    }

    public static function voice(string $kind, string $id, string $model, array $usage): bool
    {
        $input = $usage['input_tokens'] ?? null;
        $output = $usage['output_tokens'] ?? null;
        $seconds = $usage['seconds'] ?? null;

        return self::record('openai', $kind, $id, $model, $input, $output, $seconds, self::estimate($kind, $model, $usage));
    }

    public static function sessionToken(int $userId, ?string $realtimeModel, string $transcriptionModel): string
    {
        return Crypt::encryptString(json_encode([
            'session' => (string) Str::uuid(),
            'user' => $userId,
            'issued_at' => now()->timestamp,
            'expires' => now()->addDay()->timestamp,
            'realtime' => $realtimeModel,
            'transcription' => $transcriptionModel,
        ], JSON_THROW_ON_ERROR));
    }

    public static function session(string $token, int $userId): ?array
    {
        try {
            $session = json_decode(Crypt::decryptString($token), true);
        } catch (DecryptException) {
            return null;
        }

        return isset($session['session'], $session['user'], $session['expires'], $session['transcription'])
            && $session['user'] === $userId && $session['expires'] >= now()->timestamp
            ? $session
            : null;
    }

    private static function record(
        string $provider, string $kind, string $id, string $model,
        mixed $input, mixed $output, mixed $seconds, ?float $cost,
    ): bool {
        try {
            DB::table('ai_usage_events')->insertOrIgnore([
                'event_key' => hash('sha256', "$provider:$kind:$id"),
                'provider' => $provider,
                'kind' => $kind,
                'model' => Str::limit($model, 191, ''),
                'input_tokens' => is_numeric($input) ? (int) $input : null,
                'output_tokens' => is_numeric($output) ? (int) $output : null,
                'audio_seconds' => is_numeric($seconds) ? (float) $seconds : null,
                'cost_usd' => $cost !== null && is_finite($cost) && $cost >= 0 ? round($cost, 10) : null,
                'created_at' => now(),
            ]);

            return true;
        } catch (Throwable $e) {
            // Accounting must not interrupt a paid request or expose provider payloads.
            Log::warning('Could not record AI usage.', ['provider' => $provider, 'kind' => $kind, 'code' => $e->getCode()]);

            return false;
        }
    }

    private static function estimate(string $kind, string $model, array $usage): ?float
    {
        $model = preg_replace('/-\d{4}-\d{2}-\d{2}$/', '', $model);
        if (isset($usage['seconds'])) {
            $price = config('ai_usage.per_minute')[$model] ?? null;

            return $price === null ? null : $usage['seconds'] * $price / 60;
        }

        $rates = config('ai_usage.'.$kind)[$model] ?? null;
        if ($rates === null || ! isset($usage['input_tokens'], $usage['output_tokens'])) {
            return null;
        }

        $inputDetails = $usage['input_token_details'] ?? [];
        $cached = $inputDetails['cached_tokens_details'] ?? [];
        $inputs = self::split($inputDetails, (int) $usage['input_tokens']);
        $outputs = $kind === 'transcription'
            ? ['text' => (int) $usage['output_tokens'], 'audio' => 0, 'image' => 0]
            : self::split($usage['output_token_details'] ?? [], (int) $usage['output_tokens']);
        $cachedTotal = (int) ($inputDetails['cached_tokens'] ?? 0);
        $cachedInputs = self::split($cached, $cachedTotal);

        if ($inputs === null || $outputs === null || $cachedInputs === null) {
            return null;
        }

        $amount = 0;
        foreach ($inputs as $medium => $count) {
            $cachedCount = $cachedInputs[$medium];
            if ($cachedCount > $count || (! isset($rates[$medium]) && ($count || $outputs[$medium]))) {
                return null;
            }
            [$unitInput, $unitCached, $unitOutput] = $rates[$medium] ?? [0, 0, 0];
            $amount += ($count - $cachedCount) * $unitInput
                + $cachedCount * $unitCached + $outputs[$medium] * $unitOutput;
        }

        return $amount / 1_000_000;
    }

    private static function split(array $details, int $total): ?array
    {
        $tokens = [
            'text' => (int) ($details['text_tokens'] ?? 0),
            'audio' => (int) ($details['audio_tokens'] ?? 0),
            'image' => (int) ($details['image_tokens'] ?? 0),
        ];

        return array_sum($tokens) === $total ? $tokens : null;
    }
}
