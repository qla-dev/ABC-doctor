<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    public const KINDS = ['plan' => 'One month of a plan', 'minutes' => 'Voice minutes', 'messages' => 'Message credits'];

    protected $fillable = ['kind', 'plan', 'amount', 'expires_at'];

    protected $hidden = ['code', 'code_hash'];

    protected static function booted(): void
    {
        static::creating(function (Voucher $voucher) {
            $code = bin2hex(random_bytes(12));
            $voucher->code = $code;
            $voucher->code_hash = hash('sha256', $code);
        });
    }

    protected function casts(): array
    {
        return [
            'code' => 'encrypted',
            'amount' => 'integer',
            'redeemed_by' => 'integer',
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
            'redeemed_at' => 'datetime',
            'plan_starts_at' => 'datetime',
            'plan_ends_at' => 'datetime',
        ];
    }

    public function rewardLabel(): string
    {
        return match ($this->kind) {
            'plan' => 'One month of '.ucfirst($this->plan),
            'minutes' => $this->amount.' voice minutes',
            'messages' => $this->amount.' message credits',
        };
    }

    public function status(): string
    {
        return match (true) {
            $this->redeemed_at !== null => 'Redeemed',
            $this->revoked_at !== null => 'Revoked',
            $this->expires_at?->isPast() === true => 'Expired',
            default => 'Available',
        };
    }
}
