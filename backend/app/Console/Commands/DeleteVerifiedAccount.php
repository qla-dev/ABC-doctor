<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\DeleteAccount;
use Illuminate\Console\Command;

class DeleteVerifiedAccount extends Command
{
    protected $signature = 'abc:delete-account {email : Email of the verified requester}';

    protected $description = 'Fulfill a verified ABC Doctors account deletion request';

    public function handle(DeleteAccount $delete): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user || $user->is_admin) {
            $this->error('No eligible account matches that email.');

            return self::FAILURE;
        }

        if (! $this->confirm("Permanently delete the verified account {$user->email} and its app data?")) {
            return self::FAILURE;
        }

        $apple = $delete->handle($user);
        $this->info('Account deleted.');

        if ($apple) {
            $this->line('Ask the requester to remove ABC Doctors in their Apple Account under Sign in with Apple.');
        }

        return self::SUCCESS;
    }
}
