<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\EvaluatePractice;
use App\Models\Conversation;
use App\Models\ScenarioCase;
use App\Models\Workflow;
use App\Services\Practice;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PracticeController extends Controller
{
    public function workflows(Request $r)
    {
        return ApiResponse::ok(Workflow::whereNotNull('published')->where('archived', false)->whereHas('cases', fn ($q) => $q->whereNotNull('published')->where('archived', false))->get()->map(fn ($w) => ['id' => $w->id, 'name' => $w->published['name'], 'purpose' => $w->published['purpose'], 'enabled' => ! in_array($w->id, $r->user()->disabled_workflows ?? [])]));
    }

    public function preferences(Request $r)
    {
        $d = $r->validate(['disabled' => 'present|array', 'disabled.*' => 'integer|exists:workflows,id']);
        $r->user()->forceFill(['disabled_workflows' => array_values(array_unique($d['disabled']))])->save();

        return ApiResponse::ok(null);
    }

    public function scenarios(Request $r)
    {
        $data = $r->validate(['workflow_id' => 'sometimes|integer|min:1']);
        $workflowId = $data['workflow_id'] ?? null;

        $scenarios = ScenarioCase::whereNotNull('published')->where('archived', false)
            ->whereHas('workflow', fn ($query) => $query->whereNotNull('published')->where('archived', false))
            ->when($workflowId, fn ($query) => $query->where('workflow_id', $workflowId))
            ->with('workflow:id,published')
            ->orderBy('workflow_id')->orderBy('id')->get(['id', 'workflow_id', 'published'])
            ->map(fn ($case) => [
                'id' => $case->id,
                'name' => $case->published['name'],
                'workflow_name' => $case->workflow->published['name'],
            ]);

        return ApiResponse::ok($scenarios);
    }

    public function start(Request $r, Practice $p)
    {
        $d = $r->validate([
            'workflow_id' => 'nullable|integer|exists:workflows,id',
            'mode' => ['sometimes', 'required', \App\Support\ConversationMode::RULE],
            'gender' => 'sometimes|nullable|string|in:any,M,F',
            'age_band' => 'sometimes|nullable|string|in:18-34,35-54,55-74,75+',
            'include_disabled_workflows' => 'sometimes|boolean',
            'scenario_ids' => 'sometimes|array|min:1',
            'scenario_ids.*' => 'required|integer|min:1|distinct',
            'difficulty' => 'sometimes|in:easy,medium,hard',
        ]);

        $mode = $d['mode'] ?? 'high_quality_voice';
        \App\Support\ConversationMode::validate($mode, \App\Models\MarkSkill::where('key', 'patient_simulator')->firstOrFail());
        $conversation = $p->start(
            $r->user(),
            workflowId: $d['workflow_id'] ?? null,
            gender: $d['gender'] ?? null,
            ageBand: $d['age_band'] ?? null,
            includeDisabledWorkflows: $r->boolean('include_disabled_workflows'),
            scenarioIds: $d['scenario_ids'] ?? null,
            difficulty: $d['difficulty'] ?? null,
        );
        $conversation->update(['modality' => \App\Support\ConversationMode::input($mode)]);
        if ($mode !== 'high_quality_voice') app(\App\Services\MarkResponder::class)->open($conversation);
        return ApiResponse::ok($conversation->load(['skill', 'messages']), 'Practice started.', [], 201);
    }

    public function show(Conversation $conversation)
    {
        $a = $conversation->attempt()->firstOrFail();

        return ApiResponse::ok(['conversation_id' => $conversation->id, 'status' => $a->status, 'brief' => $a->snapshot['workflow']['brief']."\n\n".$a->snapshot['case']['visible'], 'report' => $a->report]);
    }

    public function event(Request $r, Conversation $conversation)
    {
        $a = $conversation->attempt()->firstOrFail();
        abort_unless($a->status === 'active', 409, 'Attempt has ended.');
        $d = $r->validate(['event_key' => 'required|string|max:100', 'kind' => 'required|in:action,stage,finish_requested', 'description' => 'required|string|max:2000', 'stage' => 'nullable|string|max:120']);
        if ($d['kind'] === 'stage') {
            abort_unless(in_array($d['stage'] ?? null, array_column($a->snapshot['workflow']['stages'], 'name')), 422, 'Unknown stage.');
        }
        $event = $a->events()->firstOrCreate(['event_key' => $d['event_key']], ['kind' => $d['kind'], 'payload' => array_intersect_key($d, array_flip(['description', 'stage']))]);

        return ApiResponse::ok(['recorded' => true, 'kind' => $event->kind]);
    }

    public function finish(Request $request, Conversation $conversation)
    {
        $data = $request->validate(['transcript_complete'=>'sometimes|boolean']);
        [$a, $evaluate] = DB::transaction(function () use ($conversation, $data) {
            $thread = Conversation::whereKey($conversation->id)->lockForUpdate()->firstOrFail();
            $a = $thread->attempt()->lockForUpdate()->first();
            if (! $a) {
                abort_unless($thread->patient_case, 404);
                $a = Practice::patientReview($thread);
            }
            if (($data['transcript_complete'] ?? true) === false) {
                $a->events()->firstOrCreate(['event_key' => 'transcript_gap'], [
                    'kind' => 'transcript_gap', 'payload' => ['description' => 'Some audio was not transcribed before the call ended.'],
                ]);
            }
            // A worker killed mid-request may never run the job's failed() callback.
            $stalled = $a->status === 'evaluating'
                && $a->updated_at->lte(now()->subSeconds(EvaluatePractice::TIMEOUT_SECONDS));
            $evaluate = $stalled || in_array($a->status, ['active', 'evaluation_failed'], true);
            if ($evaluate) {
                $a->update(['status' => 'evaluating', 'evaluation_revision' => $a->evaluation_revision + 1]);
            }

            return [$a, $evaluate];
        });

        // Run only after releasing the conversation lock. On shared hosting the job
        // runs synchronously and may already have completed or failed by response time.
        if ($evaluate) {
            try {
                EvaluatePractice::dispatch($a->id, $a->evaluation_revision)->onConnection(config('practice.evaluation_connection'))->afterCommit();
            } catch (\Throwable $error) {
                if ($a->fresh()?->status !== 'evaluation_failed') {
                    throw $error;
                }
                report($error);
            }
            $a->refresh();
        }

        return ApiResponse::ok(['status' => $a->status]);
    }
}
