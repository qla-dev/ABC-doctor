<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $catalog = json_decode(file_get_contents(resource_path('handbook-catalog.json')), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($catalog) {
            $now = now();
            $fieldIds = [];
            foreach ($catalog['fields'] as $index => $field) {
                $fieldIds[$field['id']] = DB::table('handbook_fields')->where('slug', $field['id'])->value('id')
                    ?? DB::table('handbook_fields')->insertGetId([
                        'slug' => $field['id'], 'name' => $field['name'], 'position' => ($index + 1) * 10,
                        'published' => true, 'created_at' => $now, 'updated_at' => $now,
                    ]);
            }

            foreach ($catalog['topics'] as $index => $topic) {
                if (DB::table('handbook_topics')->where('slug', $topic['id'])->exists()) {
                    continue;
                }
                DB::table('handbook_topics')->insert([
                    'handbook_field_id' => $fieldIds[$topic['field']],
                    'slug' => $topic['id'], 'title' => $topic['title'], 'subtitle' => $topic['subtitle'],
                    'read_time_minutes' => $topic['readTimeMinutes'], 'high_yield_rating' => $topic['highYieldRating'],
                    'position' => ($index + 1) * 10, 'published' => true,
                    'content' => json_encode($topic['content'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        });
    }

    public function down(): void
    {
        // Imported entries can be edited in the admin after migration.
        // Keep those edits if only this migration is rolled back.
    }
};
