<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * One call to OpenRouter's chat completions, and nothing else.
 *
 * Kept separate from MarkResponder so the thing that decides WHAT to say is not also the thing
 * that knows how to speak HTTP — swapping providers later touches this file only.
 */
class OpenRouterClient
{
    public function configured(): bool
    {
        return filled(config('services.openrouter.key'));
    }

    public function model(): string
    {
        return (string) config('services.openrouter.model');
    }

    /**
     * @param list<array{role: string, content: string}> $messages
     * @return array{content: string, usage: array<string, mixed>, latency_ms: int}
     *
     * @throws \RuntimeException when the call fails or comes back without a reply
     */
    public function chat(array $messages, ?string $preferred = null, array $tools = [], ?callable $onTool = null): array
    {
        $models = array_values(array_unique(array_filter([
            $preferred,
            $this->model(),
            (string) config('services.openrouter.fallback_model'),
        ])));

        $last = null;

        foreach ($models as $model) {
            try {
                $turns = $messages;
                for ($round = 0; $round < 8; $round++) {
                    $reply = $this->call($model, $turns, $tools);
                    if (empty($reply['tool_calls'])) return $reply;
                    $turns[] = ['role' => 'assistant', 'content' => $reply['content'] ?: null, 'tool_calls' => $reply['tool_calls']];
                    foreach ($reply['tool_calls'] as $tool) {
                        $result = $onTool ? $onTool($tool['function']['name'], json_decode($tool['function']['arguments'], true, 512, JSON_THROW_ON_ERROR), $tool['id']) : ['error' => 'Tool unavailable'];
                        $turns[] = ['role' => 'tool', 'tool_call_id' => $tool['id'], 'content' => json_encode($result)];
                    }
                }
                throw new \RuntimeException('AI exceeded the action limit. Please retry.');
            } catch (\RuntimeException $e) {
                // A dead slug or a rate limit on the primary should cost a retry, not the turn.
                $last = $e;
            }
        }

        throw $last ?? new \RuntimeException('No OpenRouter model configured.');
    }

    /**
     * @param list<array{role: string, content: string}> $messages
     * @return array{content: string, model: string, usage: array<string, mixed>, latency_ms: int}
     */
    private function call(string $model, array $messages, array $tools = []): array
    {
        $started = microtime(true);

        $response = Http::withToken((string) config('services.openrouter.key'))
            ->timeout((int) config('services.openrouter.timeout'))
            ->withHeaders([
                // OpenRouter attributes usage to these; they are not credentials.
                'HTTP-Referer' => (string) config('app.url'),
                'X-Title' => (string) config('app.name'),
            ])
            ->acceptJson()
            ->post(rtrim((string) config('services.openrouter.base_url'), '/').'/chat/completions', [
                'model' => $model,
                'messages' => $messages,
            ] + ($tools ? ['tools' => $tools] : []));

        $latency = (int) round((microtime(true) - $started) * 1000);

        if ($response->failed()) {
            // The body carries the useful part — a bad model slug, no credit, a rate limit —
            // and the status alone never says which.
            $reason = $response->json('error.message') ?? $response->body();
            Log::warning('OpenRouter call failed', ['status' => $response->status(), 'reason' => $reason]);

            throw new \RuntimeException("OpenRouter {$response->status()}: {$reason}");
        }

        $usage = (array) ($response->json('usage') ?? []);
        AiUsage::text(
            (string) ($response->json('id') ?? \Illuminate\Support\Str::uuid()),
            (string) ($response->json('model') ?? $model),
            $usage,
        );

        $content = $response->json('choices.0.message.content');

        $toolCalls = $response->json('choices.0.message.tool_calls') ?? [];
        if (! $toolCalls && (! is_string($content) || trim($content) === '')) {
            throw new \RuntimeException('OpenRouter returned no content.');
        }

        return [
            'content' => trim($content ?? ''),
            'tool_calls' => $toolCalls,
            'model' => $model,
            'usage' => $usage,
            'latency_ms' => $latency,
        ];
    }
}
