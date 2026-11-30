<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HandbookField extends Model
{
    protected $fillable = ['slug', 'name', 'icon', 'position', 'published'];

    protected $casts = ['published' => 'boolean'];

    public function topics(): HasMany
    {
        return $this->hasMany(HandbookTopic::class);
    }
}
