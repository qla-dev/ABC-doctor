<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyChallengeAttempt extends Model
{
    protected $fillable = ['daily_challenge_id', 'user_id', 'day', 'review'];

    protected $casts = ['review' => 'array'];
}
