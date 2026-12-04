<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('triage_scenarios', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('title', 180);
            $table->string('icon', 40);
            $table->text('description');
            $table->text('typical_cases');
            $table->json('basic_questions');
            $table->json('red_flags');
            $table->unsignedInteger('position')->default(0);
            $table->boolean('published')->default(false);
            $table->index(['published', 'position']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('triage_scenarios');
    }
};
