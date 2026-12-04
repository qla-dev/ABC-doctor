<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $scenarios = json_decode(file_get_contents(resource_path('triage-scenarios.json')), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($scenarios): void {
            $now = now();
            foreach ($scenarios as $index => $scenario) {
                if (DB::table('triage_scenarios')->where('slug', $scenario['id'])->exists()) {
                    continue;
                }

                DB::table('triage_scenarios')->insert([
                    'slug' => $scenario['id'],
                    'title' => $scenario['complaintName'],
                    'icon' => $scenario['iconName'],
                    'description' => $scenario['description'],
                    'typical_cases' => $scenario['typicalCases'],
                    'basic_questions' => json_encode($scenario['basicQuestions'], JSON_THROW_ON_ERROR),
                    'red_flags' => json_encode($scenario['redFlags'], JSON_THROW_ON_ERROR),
                    'position' => ($index + 1) * 10,
                    'published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });
    }

    public function down(): void
    {
        // Keep editorial changes if only the import is rolled back.
    }
};
