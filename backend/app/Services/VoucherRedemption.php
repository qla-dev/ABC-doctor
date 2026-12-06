<?php

namespace App\Services;

use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;

class VoucherRedemption
{
    public function redeem(User $recipient, string $code): Voucher
    {
        return DB::transaction(function () use ($recipient, $code) {
            $user = User::whereKey($recipient->id)->lockForUpdate()->firstOrFail();
            $voucher = Voucher::query()->where('code_hash', hash('sha256', $code))->lockForUpdate()->firstOrFail();

            if ($voucher->redeemed_at) {
                abort_unless($voucher->redeemed_by === $user->id, 409, 'This voucher was already redeemed.');

                return $voucher;
            }

            abort_if($voucher->revoked_at || $voucher->expires_at?->isPast(), 410, 'This voucher is no longer available.');
            $now = now();
            if ($voucher->kind === 'plan') {
                $start = $now->copy();
                $tiers = $voucher->plan === 'pro' ? ['pro'] : ['basic', 'pro'];
                if (in_array($user->subscription_tier, $tiers, true) && $user->subscription_expires_at?->gt($start)) {
                    $start = $user->subscription_expires_at->copy();
                }
                $reservedUntil = Voucher::query()->where('redeemed_by', $user->id)
                    ->whereIn('plan', $tiers)->orderByDesc('plan_ends_at')->first();
                if ($reservedUntil?->plan_ends_at?->gt($start)) {
                    $start = $reservedUntil->plan_ends_at->copy();
                }
                $voucher->plan_starts_at = $start;
                $voucher->plan_ends_at = $start->copy()->addMonthNoOverflow();
            } else {
                $column = $voucher->kind === 'minutes' ? 'voice_minutes_balance' : 'messages_balance';
                $user->increment($column, $voucher->amount);
            }

            $voucher->redeemed_by = $user->id;
            $voucher->redeemed_at = $now;
            $voucher->save();

            return $voucher;
        }, attempts: 3);
    }

    /** @return array{subscription_tier: ?string, subscription_expires_at: ?string} */
    public function effectivePlan(User $user): array
    {
        $tier = $user->subscription_tier;
        $end = $user->subscription_expires_at;
        $now = now();
        $gift = Voucher::query()->where('redeemed_by', $user->id)
            ->where('plan_starts_at', '<=', $now)->where('plan_ends_at', '>', $now)
            ->orderByRaw("CASE WHEN plan = 'pro' THEN 0 ELSE 1 END")->orderByDesc('plan_ends_at')->first();

        if ($gift && (! $end?->gt($now) || ($gift->plan === 'pro' && $tier !== 'pro')
            || ($gift->plan === $tier && $gift->plan_ends_at->gt($end)))) {
            $tier = $gift->plan;
            $end = $gift->plan_ends_at;
        }

        return ['subscription_tier' => $tier, 'subscription_expires_at' => $end?->toIso8601String()];
    }
}
