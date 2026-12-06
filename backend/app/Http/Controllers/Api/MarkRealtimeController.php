<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\AiUsage;
use App\Services\MarkInstructions;
use App\Services\OpenAiRealtimeClient;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarkRealtimeController extends Controller
{
    public function duration(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:2048'],
            'seconds' => ['required', 'integer', 'min:1', 'max:3600'],
        ]);
        $userId = $request->user()->id;
        $session = AiUsage::session($data['token'], $userId);
        abort_unless(isset($session['realtime'], $session['issued_at']), 403);
        abort_if($data['seconds'] > now()->timestamp - $session['issued_at'] + 1, 422, 'Invalid connected duration.');

        $minutes = (int) ceil($data['seconds'] / 60);
        $result = DB::transaction(function () use ($userId, $session, $minutes) {
            $user = User::whereKey($userId)->lockForUpdate()->firstOrFail();
            $calls = DB::table('voice_credit_sessions');
            $previous = (int) $calls->where('id', $session['session'])->value('charged_minutes');
            $balance = $user->voice_minutes_balance;
            $charge = min($balance, max(0, $minutes - $previous));
            if ($charge > 0) {
                $user->decrement('voice_minutes_balance', $charge);
                DB::table('voice_credit_sessions')->updateOrInsert(
                    ['id' => $session['session']],
                    ['user_id' => $userId, 'charged_minutes' => $previous + $charge],
                );
            }

            return ['voice_minutes' => $balance - $charge, 'charged_minutes' => $previous + $charge];
        }, attempts: 3);

        return ApiResponse::ok($result);
    }

    public function usage(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:2048'],
            'kind' => ['required', 'in:realtime,transcription'],
            'id' => ['required', 'string', 'max:110', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'usage' => ['required', 'array:input_tokens,output_tokens,input_token_details,output_token_details,seconds'],
            'usage.input_tokens' => ['required_without:usage.seconds', 'integer', 'min:0', 'max:1000000'],
            'usage.output_tokens' => ['required_without:usage.seconds', 'integer', 'min:0', 'max:1000000'],
            'usage.seconds' => ['prohibited_unless:kind,transcription', 'numeric', 'min:0', 'max:3600'],
            'usage.input_token_details' => ['sometimes', 'nullable', 'array:text_tokens,audio_tokens,image_tokens,cached_tokens,cached_tokens_details'],
            'usage.input_token_details.cached_tokens' => ['sometimes', 'integer', 'min:0', 'max:1000000'],
            'usage.input_token_details.cached_tokens_details' => ['sometimes', 'nullable', 'array:text_tokens,audio_tokens,image_tokens'],
            'usage.output_token_details' => ['sometimes', 'nullable', 'array:text_tokens,audio_tokens,image_tokens'],
            ...collect(['input_token_details', 'input_token_details.cached_tokens_details', 'output_token_details'])
                ->crossJoin(['text_tokens', 'audio_tokens', 'image_tokens'])
                ->mapWithKeys(fn (array $keys) => ['usage.'.implode('.', $keys) => ['sometimes', 'integer', 'min:0', 'max:1000000']])
                ->all(),
        ]);
        $session = AiUsage::session($data['token'], $request->user()->id);
        $model = $session[$data['kind']] ?? null;
        abort_unless($model, 403);

        if (! AiUsage::voice($data['kind'], $session['session'].':'.$data['id'], $model, $data['usage'])) {
            return ApiResponse::fail('Usage could not be recorded.', [], 503);
        }

        return ApiResponse::ok(null, 'Usage received.');
    }

    /**
     * One side of a spoken turn, saved as an ordinary message.
     *
     * A realtime call runs peer to peer between the phone and OpenAI; the server never hears it.
     * Without this the whole consultation exists only as audio nobody kept, and history shows a
     * thread with a single opening line and nothing after it.
     *
     * Deliberately NOT `POST /messages`: that one answers. These turns have already been spoken
     * and answered inside the call, so asking the text model to reply again would put a second,
     * contradictory Mark into the same thread.
     */
    public function transcript(Request $request): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['required', 'integer', 'exists:conversations,id'],
            'role' => ['required', 'string', 'in:user,assistant'],
            'body' => ['required', 'string', 'max:4000'],
            'item_id' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-Z0-9_-]+$/'],
        ]);

        $conversation = Conversation::findOrFail($data['conversation_id']);

        $attributes = [
            'conversation_id' => $conversation->id,
            'role' => $data['role'],
            'body' => trim($data['body']),
            'modality' => 'voice',
            'meta' => ['transcript' => true],
            'sent_at' => now(),
        ];
        // Retrying an upload after a dropped connection must not duplicate spoken turns.
        $message = filled($data['item_id'] ?? null)
            ? Message::firstOrCreate([
                'conversation_id' => $conversation->id,
                'realtime_item_id' => $data['item_id'],
            ], $attributes)
            : Message::create($attributes);

        if ($conversation->last_message_at === null || $message->sent_at->greaterThan($conversation->last_message_at)) {
            $conversation->update(['last_message_at' => $message->sent_at]);
        }

        if ($message->wasRecentlyCreated && ($attempt = $conversation->attempt) && $attempt->status !== 'active') {
            $attempt->increment('evaluation_revision');
            $attempt->update(['status'=>'evaluating','report'=>null]);
            \App\Jobs\EvaluatePractice::dispatch($attempt->id,$attempt->evaluation_revision)->onConnection(config('practice.evaluation_connection'))->delay(now()->addSeconds(2));
        }

        return ApiResponse::ok($message, 'Transcript saved.', [], 201);
    }

    /**
     * A key for one spoken session, cut for the skill the thread is in.
     *
     * Voice does not go through OpenRouter — a realtime model is not something it lets a caller
     * select — so this is the one place the app talks to OpenAI, and it only ever receives the
     * ephemeral key.
     */
    public function store(Request $request, OpenAiRealtimeClient $openai): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['required', 'integer', 'exists:conversations,id'],
        ]);

        $conversation = Conversation::with('skill')->findOrFail($data['conversation_id']);
        abort_if($conversation->attempt && $conversation->attempt->status !== 'active', 409, 'This exercise has ended.');
        $skill = $conversation->skill;
        $request->validate(['mode' => ['sometimes', 'required', \App\Support\ConversationMode::RULE]]);
        if ($request->has('mode')) \App\Support\ConversationMode::validate($request->input('mode'), $skill, true);

        if (! $skill?->supports_voice) {
            return ApiResponse::fail(
                'This skill does not accept voice.',
                ['modality' => [sprintf('The skill %s does not accept voice.', $skill?->key)]],
            );
        }

        if (! $openai->configured()) {
            return ApiResponse::fail('Voice is not configured.', ['key' => ['OPENAI_API_KEY is not set.']], 503);
        }

        $balance = $request->user()->voice_minutes_balance;
        abort_if($balance <= 0, 402, 'No voice minutes remaining.');

        try {
            $history = $conversation->messages()->whereIn('role', ['user', 'assistant'])
                ->get(['id', 'role', 'body'])->toArray();
            $opens = $skill->opens_conversation && count($history) === 0;
            $instructions = app(MarkInstructions::class)->for($conversation, voice: true);
            $instructions .= "\n\n".($opens
                ? ($conversation->attempt ? 'Begin the authored practice encounter with its brief and visible facts. Do not reveal hidden facts.' : (string) $skill->opening_prompt)
                : 'Nastavljaš isti razgovor. Prethodne poruke će biti učitane prije nego čuješ korisnika. Ne predstavljaj se ponovo i ne započinji novi slučaj. Čekaj sljedeću poruku.');

            $secret = $openai->mint(
                $instructions,
                $conversation->voice,
                $conversation->context,
                $skill->reply_modality === 'text',
                $conversation->attempt ? \App\Services\Practice::tools() : [],
            );
            $secret['history'] = $history;
            $secret['opens_conversation'] = $opens;
            $secret['max_connected_seconds'] = min(3600, $balance * 60);
            $secret['usage_token'] = AiUsage::sessionToken(
                $request->user()->id, $secret['model'], (string) config('services.openai.transcribe_model'),
            );
        } catch (\Throwable $e) {
            return ApiResponse::fail('Could not start a voice session.', ['openai' => [$e->getMessage()]], 502);
        }

        return ApiResponse::ok($secret, 'Voice session ready.', [
            'conversation_id' => $conversation->id,
            'skill' => $skill->key,
            'opens_conversation' => $opens,
        ]);
    }

    /**
     * A key for a session that only listens, for the words appearing in the composer while a
     * voice message is still being spoken.
     *
     * Unlike `store` this does not need a thread and does not care what the skill is: nothing is
     * being answered, so there is no persona to load and no modality to refuse. A conversation
     * id, when there is one, only lends its case to the transcriber's prompt — a patient whose
     * complaint is already known is a patient whose terms come back spelled correctly.
     */
    public function transcription(Request $request, OpenAiRealtimeClient $openai): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['nullable', 'integer', 'exists:conversations,id'],
        ]);

        if (! $openai->configured()) {
            return ApiResponse::fail('Voice is not configured.', ['key' => ['OPENAI_API_KEY is not set.']], 503);
        }

        $context = isset($data['conversation_id'])
            ? Conversation::find($data['conversation_id'])?->context
            : null;

        try {
            $secret = $openai->mintTranscription($context);
            $secret['usage_token'] = AiUsage::sessionToken($request->user()->id, null, $secret['model']);
        } catch (\Throwable $e) {
            return ApiResponse::fail('Could not start a transcription session.', ['openai' => [$e->getMessage()]], 502);
        }

        return ApiResponse::ok($secret, 'Transcription session ready.');
    }
}
