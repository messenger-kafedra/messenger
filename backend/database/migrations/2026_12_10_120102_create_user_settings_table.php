<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->primary('user_id');
            $table->enum('theme', ['light', 'dark'])->default('light');
            $table->boolean('sound_enabled')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
