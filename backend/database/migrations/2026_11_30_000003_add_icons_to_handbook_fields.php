<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $catalog = json_decode(file_get_contents(resource_path('handbook-catalog.json')), true, flags: JSON_THROW_ON_ERROR);

        if (! Schema::hasColumn('handbook_fields', 'icon')) {
            Schema::table('handbook_fields', fn (Blueprint $table) => $table->string('icon', 64)->nullable());
        }

        DB::transaction(function () use ($catalog) {
            foreach ($catalog['fields'] as $field) {
                DB::table('handbook_fields')->where('slug', $field['id'])->whereNull('icon')->update(['icon' => $field['icon']]);
            }
            DB::table('handbook_fields')->whereNull('icon')->update(['icon' => 'Stethoscope']);
        });
    }

    public function down(): void
    {
        Schema::table('handbook_fields', fn (Blueprint $table) => $table->dropColumn('icon'));
    }
};
