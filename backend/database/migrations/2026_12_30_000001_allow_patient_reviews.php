<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('practice_attempts', fn (Blueprint $table) => $table->unsignedBigInteger('workflow_id')->nullable()->change());
    }

    public function down(): void
    {
        Schema::table('practice_attempts', fn (Blueprint $table) => $table->unsignedBigInteger('workflow_id')->nullable(false)->change());
    }
};
