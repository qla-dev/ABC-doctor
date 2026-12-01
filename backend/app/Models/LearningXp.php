<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningXp extends Model
{
    protected $table = 'learning_xp';

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $fillable = ['user_id', 'days'];

    protected $casts = ['days' => 'array'];
}
