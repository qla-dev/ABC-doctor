<?php

namespace App\Services;

use App\Models\DailyChallengeAttempt;
use App\Models\Message;

class StudyMistakes
{
    public static function forUser(int $userId, array $missedMessageIds): array
    {
        $mistakes = Message::query()->whereIn('id', $missedMessageIds)
            ->where('role', Message::ROLE_ASSISTANT)->whereNotNull('meta->quiz')
            ->whereHas('conversation', fn ($query) => $query->where('user_id', $userId))
            ->orderByDesc('id')->get()->map(function (Message $message) {
                $quiz = $message->meta['quiz'];

                return ['question' => $quiz['question'], 'explanation' => $quiz['explanation'] ?? null];
            })->all();

        foreach (DailyChallengeAttempt::where('user_id', $userId)->orderByDesc('day')->limit(20)->get() as $attempt) {
            foreach ($attempt->review['questions'] ?? [] as $question) {
                if ($question['answer'] !== $question['correct']) {
                    $mistakes[] = ['question' => $question['prompt'], 'explanation' => $question['explanation'] ?? null];
                }
            }
        }

        return array_slice($mistakes, 0, 20);
    }
}
