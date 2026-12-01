<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DailyChallenge;
use App\Models\DailyChallengeAttempt;
use App\Models\LearningXp;
use App\Models\User;
use App\Services\DailyLearning;
use App\Services\StudyMistakes;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DailyChallengeController extends Controller
{
    public function missedQuestions(Request $request): JsonResponse
    {
        $data = $request->validate(['message_ids' => ['present', 'array', 'list', 'max:20'], 'message_ids.*' => ['integer', 'min:1']]);

        return ApiResponse::ok(StudyMistakes::forUser($request->user()->id, $data['message_ids']));
    }

    public function today(Request $request): JsonResponse
    {
        $userId = $request->user()->id;
        $today = DailyLearning::today();
        $attempts = DailyChallengeAttempt::where('user_id', $userId)->orderByDesc('day')->get();
        $xp = LearningXp::find($userId)?->days ?? [];
        $quizScore = ['answered' => 0, 'correct' => 0];
        foreach ($attempts as $attempt) {
            foreach ($attempt->review['questions'] ?? [] as $question) {
                if (!isset($question['answer'], $question['correct'])) {
                    continue;
                }
                $quizScore['answered']++;
                $quizScore['correct'] += (int) ($question['answer'] === $question['correct']);
            }
        }
        $challenge = DailyChallenge::where('day', $today->toDateString())->where('published', true)
            ->whereHas('topic', fn ($topic) => $topic->where('published', true)
                ->whereHas('field', fn ($field) => $field->where('published', true)))
            ->with('topic:id,slug,title')->first();

        return ApiResponse::ok([
            'challenge' => $challenge ? [
                'id' => $challenge->id,
                'day' => $challenge->day,
                'topic_id' => $challenge->topic->slug,
                'title' => $challenge->topic->title,
                'revision' => $this->revision($challenge),
                'questions' => array_map(fn (array $question) => [
                    'prompt' => $question['prompt'], 'options' => array_values($question['options']),
                ], array_values($challenge->questions)),
            ] : null,
            'history' => $attempts->map(fn ($attempt) => [
                'id' => $attempt->daily_challenge_id, 'day' => $attempt->day, 'title' => $attempt->review['title'],
            ])->values(),
            'completed_today' => $attempts->contains('day', $today->toDateString()),
            'quiz_score' => $quizScore,
            'progress' => DailyLearning::summarize($xp, $attempts->pluck('day'), $today) + ['xp_by_day' => (object) $xp],
        ]);
    }

    public function submit(Request $request, DailyChallenge $challenge): JsonResponse
    {
        $data = $request->validate([
            'revision' => ['required', 'string', 'size:64'],
            'answers' => ['required', 'array', 'list', 'min:1', 'max:20'],
            'answers.*' => ['required', 'integer', 'min:0', 'max:3'],
        ]);
        $answers = array_map(intval(...), $data['answers']);
        $userId = $request->user()->id;

        return DB::transaction(function () use ($userId, $challenge, $data, $answers) {
            $challenge = DailyChallenge::lockForUpdate()->findOrFail($challenge->id);
            $existing = $this->attempt($userId, $challenge->id);
            if ($existing) {
                abort_unless(array_column($existing->review['questions'], 'answer') === $answers, 409, 'This challenge has already been submitted.');

                return ApiResponse::ok($existing->review);
            }

            $challenge->load('topic.field');
            abort_unless($challenge->published && $challenge->day === DailyLearning::today()->toDateString()
                && $challenge->topic->published && $challenge->topic->field->published, 409, 'This daily challenge is closed.');
            abort_unless(hash_equals($this->revision($challenge), $data['revision']), 409, 'The quiz changed. Reopen the challenge.');

            $questions = array_values($challenge->questions);
            abort_unless(count($answers) === count($questions), 422, 'Answer every question before submitting.');
            $items = [];
            foreach ($questions as $index => $question) {
                $options = array_values($question['options']);
                abort_unless(array_key_exists($answers[$index], $options), 422, 'Invalid answer.');
                $items[] = [
                    'prompt' => $question['prompt'], 'options' => $options, 'answer' => $answers[$index],
                    'correct' => (int) $question['correct'], 'explanation' => $question['explanation'] ?? null,
                ];
            }
            $review = ['title' => $challenge->topic->title, 'day' => $challenge->day, 'questions' => $items];
            DailyChallengeAttempt::create(['daily_challenge_id' => $challenge->id, 'user_id' => $userId, 'day' => $challenge->day, 'review' => $review]);

            return ApiResponse::ok($review, status: 201);
        });
    }

    public function review(Request $request, DailyChallenge $challenge): JsonResponse
    {
        $attempt = $this->attempt($request->user()->id, $challenge->id);
        abort_unless($attempt, 404);

        return ApiResponse::ok($attempt->review);
    }

    public function syncXp(Request $request): JsonResponse
    {
        $data = $request->validate(['days' => ['present', 'array', 'max:5000'], 'days.*' => ['integer', 'min:1', 'max:100000']]);
        $today = DailyLearning::ordinal(DailyLearning::today());
        foreach (array_keys($data['days']) as $day) {
            abort_unless(is_int($day) && $day > 0 && $day <= $today, 422, 'Invalid learning date.');
        }

        $userId = $request->user()->id;
        DB::transaction(function () use ($userId, $data) {
            User::lockForUpdate()->findOrFail($userId);
            $progress = LearningXp::firstOrNew(['user_id' => $userId]);
            $days = $progress->days ?? [];
            foreach ($data['days'] as $day => $xp) {
                $days[$day] = max($days[$day] ?? 0, (int) $xp);
            }
            $progress->days = $days;
            if ($progress->isDirty()) $progress->save();
        });

        return ApiResponse::ok();
    }

    public function leaderboard(Request $request): JsonResponse
    {
        $ownId = (int) $request->user()->id;
        $today = DailyLearning::today();
        $completions = DailyChallengeAttempt::get(['user_id', 'day'])->groupBy('user_id');
        $aliases = ['EKG Ninja', 'Dežurna Sova', 'Kralj Kartica', 'Kviz Doktor', 'Brzi Stetoskop'];
        $ownRow = ['alias' => '', 'self' => true, 'xp' => 0, 'level' => 1, 'best_streak' => 0];
        $ranked = [];
        foreach (LearningXp::cursor() as $progress) {
            $id = (int) $progress->user_id;
            $stats = DailyLearning::summarize($progress->days, $completions->get($id, collect())->pluck('day'), $today);
            if ($stats['xp'] === 0) continue;
            $row = [
                'alias' => $aliases[$id % count($aliases)].' · '.strtoupper(substr(hash('sha256', (string) $id), 0, 4)),
                'self' => $id === $ownId,
                'xp' => $stats['xp'], 'level' => $stats['level'], 'best_streak' => $stats['best_streak'],
            ];
            $ranked[] = $row;
            if ($row['self']) $ownRow = $row;
        }

        $rank = function (string $metric) use ($ranked, $ownRow) {
            $eligible = array_values(array_filter($ranked, fn (array $row) => $row[$metric] > 0));
            usort($eligible, fn (array $a, array $b) => $b[$metric] <=> $a[$metric] ?: $b['xp'] <=> $a['xp'] ?: strcmp($a['alias'], $b['alias']));

            $rows = array_values(array_filter(array_map(fn (array $row, int $index) => $row + ['rank' => $index + 1], $eligible, array_keys($eligible)),
                fn (array $row) => $row['rank'] <= 20 || $row['self']));

            if ($ownRow['xp'] === 0 || $ownRow[$metric] === 0) {
                $rows[] = $ownRow + ['rank' => null];
            }

            return $rows;
        };

        return ApiResponse::ok(['streak' => $rank('best_streak'), 'level' => $rank('level')]);
    }

    private function revision(DailyChallenge $challenge): string
    {
        return hash('sha256', json_encode([$challenge->day, $challenge->handbook_topic_id, $challenge->questions], JSON_THROW_ON_ERROR));
    }

    private function attempt(int $userId, int $challengeId): ?DailyChallengeAttempt
    {
        return DailyChallengeAttempt::where('user_id', $userId)->where('daily_challenge_id', $challengeId)->first();
    }
}
