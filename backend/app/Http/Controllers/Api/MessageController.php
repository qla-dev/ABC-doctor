<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\MarkMessageCredits;
use App\Services\MarkResponder;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Conversation $conversation): JsonResponse
    {
        $messages = $conversation->messages()->get();

        return ApiResponse::ok($messages, 'Messages.', ['count' => $messages->count()]);
    }

    /**
     * One turn in, one turn back. Both are returned together so a client never has to guess when
     * Mark has answered or poll to find out.
     */
    public function store(Request $request, MarkResponder $mark): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['required', 'integer', 'exists:conversations,id'],
            'body' => ['required', 'string', 'max:4000'],
            'modality' => ['nullable', 'string', 'in:text,voice'],
            'mode' => ['sometimes', 'required', \App\Support\ConversationMode::RULE],
            'client_turn_id' => ['sometimes', 'required', 'uuid'],
            'quiz_question' => ['sometimes', 'boolean'],
            'automatic_prompt' => ['sometimes', 'boolean'],
        ]);

        $conversation = Conversation::with('skill')->findOrFail($data['conversation_id']);
        abort_if(($data['quiz_question'] ?? false) && ! MarkResponder::isHandbookQuiz($conversation), 422, 'This conversation is not a handbook quiz.');
        abort_if($conversation->attempt && $conversation->attempt->status !== 'active',409,'This exercise has ended.');
        // The thread's mode is the default; a request may still name one explicitly.
        if (isset($data['mode'])) \App\Support\ConversationMode::validate($data['mode'], $conversation->skill, false);
        $modality = isset($data['mode']) ? \App\Support\ConversationMode::input($data['mode']) : ($data['modality'] ?? $conversation->modality);

        // The skill's flags are the contract, so they are enforced here rather than trusted to
        // the client that drew the picker.
        if (! $conversation->skill?->accepts($modality)) {
            return ApiResponse::fail(
                "This skill does not accept {$modality}.",
                ['modality' => ["The skill \"{$conversation->skill?->key}\" does not accept {$modality}."]],
            );
        }

        // Serialize turns on the conversation, including retries whose first HTTP response was lost.
        // The reply and its input commit together; a crashed worker leaves neither half behind.
        try {
            [$sent, $reply, $opening] = \Illuminate\Support\Facades\DB::transaction(function () use ($conversation, $data, $modality, $mark, $request) {
                $conversation = Conversation::whereKey($conversation->id)->lockForUpdate()->firstOrFail();
                $key = isset($data['client_turn_id']) ? 'turn_'.$data['client_turn_id'] : null;
                if ($key && ($sent = $conversation->messages()->where('realtime_item_id', $key)->first())) {
                    abort_unless($sent->body === $data['body'] && ($sent->meta['quiz_question'] ?? false) === (bool) ($data['quiz_question'] ?? false), 409, 'Turn identifier already used.');
                    $reply = $conversation->messages()->where('realtime_item_id', 'reply_'.$data['client_turn_id'])->firstOrFail();
                    return [$sent, $reply, null];
                }
                abort_if($conversation->attempt && $conversation->attempt->status !== 'active', 409, 'This exercise has ended.');
                $confirm = ($conversation->patient_case || $conversation->attempt)
                    && preg_match('/^(?:zavr[šs]i\s+provjeru|finish\s+review|prüfung\s+beenden)[.!?]*$/iu', trim($data['body']));
                if ($confirm) {
                    $question = match ($request->getPreferredLanguage(['bs', 'en', 'de'])) {
                        'en' => 'Are you sure you want to end this session and see your review?',
                        'de' => 'Möchtest du die Übung wirklich beenden und die Auswertung ansehen?',
                        default => 'Da li ste sigurni da želite završiti vježbu i pregledati rezultate?',
                    };
                    $common = ['conversation_id' => $conversation->id, 'sent_at' => now(), 'meta' => ['review_confirmation' => true]];
                    $sent = Message::create($common + [
                        'role' => Message::ROLE_USER, 'body' => $data['body'], 'modality' => $modality, 'realtime_item_id' => $key,
                    ]);
                    $reply = Message::create($common + [
                        'role' => Message::ROLE_ASSISTANT, 'body' => $question, 'modality' => 'text',
                        'realtime_item_id' => $key ? 'reply_'.$data['client_turn_id'] : null,
                    ]);
                    $conversation->update(['last_message_at' => $reply->sent_at]);

                    return [$sent, $reply, null];
                }
                MarkMessageCredits::spend($request->user()->id);

                $opening = ! $conversation->messages()->exists() ? $mark->open($conversation) : null;
                $sent = Message::create([
                    'conversation_id' => $conversation->id, 'role' => Message::ROLE_USER,
                    'body' => $data['body'], 'modality' => $modality,
                    'realtime_item_id' => $key, 'sent_at' => now(),
                    'meta' => ['mode' => $data['mode'] ?? null, 'status' => 'completed']
                        + (($data['quiz_question'] ?? false) ? ['quiz_question' => true] : [])
                        + (($data['automatic_prompt'] ?? false) ? ['automatic_prompt' => true] : []),
                ]);
                $reply = $mark->reply($conversation, $sent);
                if ($key) $reply->update(['realtime_item_id' => 'reply_'.$data['client_turn_id']]);
                $conversation->update(['last_message_at' => $reply->sent_at]);
                return [$sent, $reply, $opening];
            });

        } catch (\RuntimeException $e) {
            if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) throw $e;
            return ApiResponse::fail('AI reply unavailable. Retry this turn.', [], 503);
        }

        return ApiResponse::ok(
            ['sent' => $sent, 'reply' => $reply, 'opening' => $opening],
            'Message sent.',
            ['conversation_id' => $conversation->id],
            201,
        );
    }
}
