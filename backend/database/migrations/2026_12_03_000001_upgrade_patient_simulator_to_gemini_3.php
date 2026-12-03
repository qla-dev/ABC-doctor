<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('mark_skills')
            ->where('key', 'patient_simulator')
            ->where('model', 'google/gemini-2.5-pro')
            ->update(['model' => 'google/gemini-3.1-pro-preview', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('mark_skills')
            ->where('key', 'patient_simulator')
            ->where('model', 'google/gemini-3.1-pro-preview')
            ->update(['model' => 'google/gemini-2.5-pro', 'updated_at' => now()]);
    }
};
