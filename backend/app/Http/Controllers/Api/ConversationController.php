<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\MarkSkill;
use App\Services\MarkResponder;
use App\Services\PatientCases;
use App\Support\ApiResponse;
use App\Support\HandbookStudy;
use App\Support\PatientVoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConversationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filter = $request->validate([
            'study_kind' => ['sometimes', Rule::in(HandbookStudy::KINDS)],
            'study_in_progress' => ['sometimes', 'boolean'],
        ]);
        $quizItems = fn ($messages) => $messages->where('role', 'assistant')->whereNotNull('meta->quiz');
        $kind = $filter['study_kind'] ?? null;
        $inProgress = $request->boolean('study_in_progress');
        $conversations = Conversation::query()->where('user_id', $request->user()->id)
            ->with(['skill', 'attempt:id,conversation_id,status'])
            ->when($request->query('skill'), fn ($q, $key) => $q->whereHas('skill', fn ($s) => $s->where('key', $key)))
            ->when($kind || $inProgress, function ($query) use ($kind, $quizItems) {
                $query->where(function ($context) use ($kind) {
                    foreach ($kind ? [$kind] : HandbookStudy::KINDS as $format) {
                        $context->orWhere('context', 'like', "handbook-study:{$format}:%");
                    }
                    if ($kind === null || $kind === 'multiple') {
                        $context->orWhere('context', 'like', 'handbook-quiz:%');
                    }
                    $context->orWhere('context', 'like', 'test-study:%');
                })->whereHas('messages', $quizItems)
                    ->withCount(['messages as study_item_count' => $quizItems]);
            })
            ->orderByRaw('COALESCE(last_message_at, created_at) DESC')
            ->orderByDesc('id')
            ->when($kind === null && ! $inProgress, fn ($query) => $query->limit(50))
            ->get();

        if ($kind || $inProgress) {
            $conversations = $conversations->filter(function ($thread) use ($kind, $inProgress) {
                $plan = HandbookStudy::testPlan($thread->context);
                $formats = $plan ? array_unique($plan['kinds']) : [HandbookStudy::fromContext($thread->context)[0] ?? null];
                $target = $plan ? count($plan['kinds']) : HandbookStudy::SET_SIZE;

                return ($kind === null || $formats === [$kind]) && (! $inProgress || $thread->study_item_count < $target);
            })->values();
        }

        return ApiResponse::ok($conversations, 'Conversations.', ['count' => $conversations->count()]);
    }

    /** A thread is opened in a skill and stays in it — the skill is what Mark is being asked to be. */
    public function store(Request $request, MarkResponder $mark, PatientCases $cases): JsonResponse
    {
        $data = $request->validate([
            'skill' => ['required', 'string', 'exists:mark_skills,key'],
            'modality' => ['nullable', 'string', 'in:text,voice'],
            'mode' => ['sometimes', 'required', \App\Support\ConversationMode::RULE],
            'context' => ['nullable', 'string', 'max:1000'],
            'sex' => ['nullable', 'string', 'in:M,F,any'],
            'title' => ['nullable', 'string', 'max:120'],
            'case_setup' => ['nullable', 'array:difficulty,specialty,gender,ageBand'],
            'case_setup.difficulty' => ['sometimes', 'required', 'in:easy,medium,hard'],
            'case_setup.specialty' => ['sometimes', 'required', 'string', 'max:100'],
            'case_setup.gender' => ['sometimes', 'required', 'in:M,F,any'],
            'case_setup.ageBand' => ['sometimes', 'required', 'in:18-34,35-54,55-74,75+'],
        ]);

        $skill = MarkSkill::where('key', $data['skill'])->firstOrFail();
        if (str_starts_with($data['context'] ?? '', 'test-study:')) {
            abort_unless($skill->key === 'study_buddy' && HandbookStudy::testPlan($data['context']), 422, 'Invalid study setup.');
        }

        if (isset($data['mode'])) {
            \App\Support\ConversationMode::validate($data['mode'], $skill);
        }
        $modality = isset($data['mode']) ? \App\Support\ConversationMode::input($data['mode']) : ($data['modality'] ?? ($skill->supports_text ? 'text' : 'voice'));

        if (! $skill->accepts($modality)) {
            return ApiResponse::fail(
                "This skill does not accept {$modality}.",
                ['modality' => [sprintf('The skill %s does not accept %s.', $skill->key, $modality)]],
            );
        }

        $patient = $skill->key === 'patient_simulator'
            ? $cases->create($data['case_setup'] ?? ['gender' => $data['sex'] ?? 'any'], $skill->model)
            : null;

        $conversation = Conversation::create([
            'user_id' => $request->user()->id,
            'mark_skill_id' => $skill->id,
            'modality' => $modality,
            // Resolved once and kept: a patient who sounds like a different person on the second
            // call is not the same patient.
            'voice' => PatientVoice::for($patient['gender'] ?? $data['sex'] ?? null),
            'context' => $patient ? null : ($data['context'] ?? null),
            'patient_case' => $patient,
            'title' => $data['title'] ?? $skill->name,
        ]);

        // Some skills speak first — a patient is sitting there before anyone asks anything.
        // Which ones is configuration on the skill rather than a branch here.
        // A spoken opening is generated once, by Realtime, from the saved case.
        if (($data['mode'] ?? ($modality === 'voice' ? 'high_quality_voice' : 'text_text')) !== 'high_quality_voice' && ($opening = $mark->open($conversation))) {
            $conversation->update(['last_message_at' => $opening->sent_at]);
        }

        return ApiResponse::ok(
            $conversation->fresh()->load(['skill', 'messages']),
            'Conversation started.',
            [],
            201,
        );
    }

    public function show(Conversation $conversation): JsonResponse
    {
        return ApiResponse::ok($conversation->load(['skill', 'messages']), 'Conversation.');
    }
}
