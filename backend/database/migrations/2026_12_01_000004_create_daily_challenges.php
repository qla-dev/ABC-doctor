<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_challenges', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->date('day')->unique();
            $table->foreignId('handbook_topic_id')->constrained()->restrictOnDelete();
            $table->json('questions');
            $table->boolean('published')->default(false);
            $table->timestamps();
        });

        Schema::create('daily_challenge_attempts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('daily_challenge_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('day');
            $table->json('review');
            $table->timestamps();
            $table->unique(['user_id', 'daily_challenge_id']);
        });

        Schema::create('learning_xp', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->foreignId('user_id')->primary()->constrained()->cascadeOnDelete();
            $table->json('days');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_xp');
        Schema::dropIfExists('daily_challenge_attempts');
        Schema::dropIfExists('daily_challenges');
    }
};
