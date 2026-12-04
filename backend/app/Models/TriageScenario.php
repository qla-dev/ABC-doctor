<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TriageScenario extends Model
{
    protected $fillable = [
        'slug', 'title', 'icon', 'description', 'typical_cases', 'basic_questions', 'red_flags', 'position', 'published',
    ];

    protected function casts(): array
    {
        return ['basic_questions' => 'array', 'red_flags' => 'array', 'position' => 'integer', 'published' => 'boolean'];
    }
}
