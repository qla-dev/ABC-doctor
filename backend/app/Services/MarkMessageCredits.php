<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

final class MarkMessageCredits
{
    private const DAILY_LIMIT = 5;

    /** @return array{limit: int, remaining: int, resets_at: string} */
    public static function daily(User $user, ?Carbon $now = null): array
    {
        $now ??= now('UTC');
        $limit = $user->google_id || $user->apple_id ? self::DAILY_LIMIT : 0;
        $used = $user->mark_free_message_day === $now->toDateString() ? $user->mark_free_messages_used : 0;

        return [
            'limit' => $limit,
            'remaining' => max(0, $limit - $used),
            'resets_at' => $now->copy()->addDay()->startOfDay()->toIso8601String(),
        ];
    }

    /** Called inside the transaction that saves the user's turn and the reply. */
    public static function spend(int $userId): void
    {
        $user = User::whereKey($userId)->lockForUpdate()->firstOrFail();
        $now = now('UTC');
        $daily = self::daily($user, $now);
        if ($daily['remaining'] > 0) {
            $user->forceFill([
                'mark_free_message_day' => $now->toDateString(),
                'mark_free_messages_used' => $daily['limit'] - $daily['remaining'] + 1,
            ])->save();

            return;
        }

        abort_if($user->messages_balance <= 0, 402, 'No message credits remaining.');
        $user->decrement('messages_balance');
    }
}
