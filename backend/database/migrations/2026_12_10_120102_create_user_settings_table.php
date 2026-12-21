<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->foreignUuid('user_id')->primary()->constrained('users')->cascadeOnDelete();

            $table->enum('theme', ['light', 'dark'])->default('light');
            $table->boolean('notifications_enabled')->default(true);
            $table->boolean('sound_enabled')->default(true);

            $table->boolean('notify_site')->default(true);
            $table->boolean('email_notifications')->default(false);
            $table->boolean('push_enabled')->default(true);

            $table->boolean('notify_new_messages')->default(true);
            $table->boolean('notify_mentions')->default(true);
            $table->boolean('notify_replies')->default(true);

            $table->enum('privacy_last_seen', ['everyone', 'contacts', 'nobody'])->default('everyone');
            $table->enum('privacy_messages', ['everyone', 'contacts'])->default('everyone');

            $table->boolean('two_factor_enabled')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
