<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteAccount
{
    public function __construct(private AppleAuthorization $apple) {}

    public function handle(User $account): bool
    {
        [$wasLinkedToApple, $appleToken] = DB::transaction(function () use ($account) {
            $user = User::query()->lockForUpdate()->findOrFail($account->id);

            if ($user->is_admin) {
                throw ValidationException::withMessages(['account' => 'Administrator accounts must be handled by support.']);
            }

            $attempts = DB::table('practice_attempts')->select('id')->where('user_id', $user->id);
            DB::table('practice_events')->whereIn('practice_attempt_id', $attempts)->delete();
            DB::table('practice_attempts')->where('user_id', $user->id)->delete();
            DB::table('conversations')->where('user_id', $user->id)->delete();
            $user->tokens()->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();

            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id', $user->id)->delete();
            }

            // Messages, purchases, Daily Challenge attempts and XP follow their foreign keys.
            $appleAuthorization = [$user->apple_id !== null, $user->apple_refresh_token];
            $user->delete();

            return $appleAuthorization;
        });

        return $wasLinkedToApple && ! $this->apple->revoke($appleToken);
    }
}
