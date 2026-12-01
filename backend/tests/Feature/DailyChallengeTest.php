<?php

namespace Tests\Feature;

use App\Models\DailyChallenge;
use App\Models\DailyChallengeAttempt;
use App\Models\HandbookTopic;
use App\Models\User;
use App\Services\DailyLearning;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DailyChallengeTest extends TestCase
{
    public function test_streak_survives_through_today_then_breaks_after_a_missed_day(): void
    {
        $today = CarbonImmutable::parse('2026-12-01', 'Europe/Sarajevo');
        $day = DailyLearning::ordinal($today);
        $xp = [$day - 8 => 20, $day - 7 => 19, $day - 3 => 20, $day - 2 => 20, $day - 1 => 20, $day => 20];
        $completed = ['2026-11-23', '2026-11-24', '2026-11-28', '2026-11-29', '2026-11-30'];

        $progress = DailyLearning::summarize($xp, $completed, $today);
        $this->assertSame(3, $progress['streak']);
        $this->assertSame([$day - 8, $day - 3, $day - 2, $day - 1], $progress['streak_days']);
        $after = DailyLearning::summarize($xp, $completed, $today->addDay());
        $this->assertSame(0, $after['streak']);
        $this->assertSame(3, $after['best_streak']);
    }

    public function test_challenge_and_xp_are_both_required_and_submission_is_locked(): void
    {
        $connection = DB::connection();
        if ($connection->getDriverName() !== 'sqlite' || $connection->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Only in-memory SQLite is permitted.');
        }
        $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
        $this->actingAs(User::factory()->create(), 'sanctum');
        $today = DailyLearning::today();
        $day = DailyLearning::ordinal($today);
        $topic = HandbookTopic::where('published', true)->firstOrFail();
        $challenge = DailyChallenge::create([
            'day' => $today->toDateString(), 'handbook_topic_id' => $topic->id, 'published' => true,
            'questions' => [['prompt' => 'Question', 'options' => ['A', 'B', 'C', 'D'], 'correct' => 1, 'explanation' => 'Explanation']],
        ]);

        $this->getJson('/api/learning/leaderboard')->assertOk()
            ->assertJsonPath('data.streak.0.self', true)->assertJsonPath('data.streak.0.rank', null)
            ->assertJsonPath('data.level.0.self', true)->assertJsonPath('data.level.0.level', 1)->assertJsonPath('data.level.0.rank', null);
        $this->postJson('/api/learning/xp', ['days' => [$day - 1 => 20, $day => 19]])->assertOk();
        $this->getJson('/api/learning/leaderboard')->assertOk()
            ->assertJsonPath('data.streak.0.self', true)->assertJsonPath('data.streak.0.rank', null)
            ->assertJsonPath('data.level.0.self', true)->assertJsonPath('data.level.0.rank', 1);
        $todayResponse = $this->getJson('/api/daily-challenge')->assertOk()
            ->assertJsonPath('data.progress.streak', 0)
            ->assertJsonPath('data.quiz_score', ['answered' => 0, 'correct' => 0])
            ->assertJsonPath('data.progress.xp_goal', 20)
            ->assertJsonPath('data.progress.xp_by_day.'.($day - 1), 20)
            ->assertJsonMissingPath('data.challenge.questions.0.correct');
        $submission = ['revision' => $todayResponse->json('data.challenge.revision'), 'answers' => [0]];
        $path = '/api/daily-challenge/'.$challenge->id;
        $original = $this->postJson($path.'/submit', $submission)->assertCreated()
            ->assertJsonPath('data.questions.0.answer', 0)->assertJsonPath('data.questions.0.correct', 1)->json('data');
        $this->getJson('/api/daily-challenge')->assertJsonPath('data.completed_today', true)
            ->assertJsonPath('data.quiz_score', ['answered' => 1, 'correct' => 0])
            ->assertJsonPath('data.progress.streak', 0);
        $this->postJson('/api/learning/xp', ['days' => [$day => 20]])->assertOk();
        $this->postJson('/api/learning/xp', ['days' => [$day => 19]])->assertOk();
        $this->getJson('/api/daily-challenge')->assertJsonPath('data.progress.streak', 1)
            ->assertJsonPath('data.progress.best_streak', 1)->assertJsonPath('data.progress.streak_days', [$day]);
        $this->getJson('/api/learning/leaderboard')->assertJsonPath('data.streak.0.self', true)->assertJsonPath('data.streak.0.best_streak', 1);

        $this->postJson($path.'/submit', $submission)->assertOk()->assertJsonPath('data', $original);
        $this->postJson($path.'/submit', array_replace($submission, ['answers' => [1]]))->assertConflict();
        $this->assertSame(1, DailyChallengeAttempt::count());
        $challenge->update(['published' => false]);
        $this->getJson($path.'/review')->assertOk()->assertJsonPath('data', $original);
        $this->actingAs(User::factory()->create(), 'sanctum');
        $this->getJson($path.'/review')->assertNotFound();
    }
}
