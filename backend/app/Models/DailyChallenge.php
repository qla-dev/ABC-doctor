<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyChallenge extends Model
{
    protected $fillable = ['day', 'handbook_topic_id', 'questions', 'published'];

    protected $casts = ['questions' => 'array', 'published' => 'boolean'];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(HandbookTopic::class, 'handbook_topic_id');
    }
}
