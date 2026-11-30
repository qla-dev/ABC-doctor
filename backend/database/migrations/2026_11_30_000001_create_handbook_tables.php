<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handbook_fields', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name', 150);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        Schema::create('handbook_topics', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('handbook_field_id')->constrained()->restrictOnDelete();
            $table->string('slug', 100)->unique();
            $table->string('title', 180);
            $table->text('subtitle')->nullable();
            $table->unsignedSmallInteger('read_time_minutes');
            $table->unsignedTinyInteger('high_yield_rating');
            $table->unsignedInteger('position')->default(0);
            $table->boolean('published')->default(false);
            $table->json('content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handbook_topics');
        Schema::dropIfExists('handbook_fields');
    }
};
