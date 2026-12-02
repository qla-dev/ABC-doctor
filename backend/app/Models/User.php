<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements \Filament\Models\Contracts\FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, \Laravel\Sanctum\HasApiTokens;

    public function canAccessPanel(\Filament\Panel $panel): bool { return (bool) $this->is_admin; }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'is_admin',
        'name',
        'email',
        'password',
        'google_id',
        'apple_id',
        'messages_balance',
        'voice_minutes_balance',
        'subscription_tier',
        'subscription_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'apple_refresh_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'apple_refresh_token' => 'encrypted',
            'is_admin' => 'boolean', 'disabled_workflows' => 'array',
            'messages_balance' => 'integer',
            'voice_minutes_balance' => 'integer',
            'subscription_expires_at' => 'datetime',
        ];
    }
}
