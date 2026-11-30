<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HandbookTopic extends Model
{
    protected $fillable = ['handbook_field_id', 'slug', 'title', 'subtitle', 'read_time_minutes', 'high_yield_rating', 'position', 'published', 'content'];

    protected $casts = ['published' => 'boolean', 'content' => 'array'];

    public function field(): BelongsTo
    {
        return $this->belongsTo(HandbookField::class, 'handbook_field_id');
    }
}
