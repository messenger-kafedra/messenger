<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('chat_id')->constrained('chats')->cascadeOnDelete();
            $table->foreignUuid('sender_id')->constrained('users')->cascadeOnDelete();
            $table->enum('type', ['TEXT', 'MEDIA'])->default('TEXT');
            $table->uuid('reply_to_message_id')->nullable();
            $table->uuid('quoted_message_id')->nullable();
            $table->text('quoted_text')->nullable();
            $table->uuid('forwarded_from_message_id')->nullable();
            $table->text('text')->nullable();
            $table->index(['chat_id', 'created_at', 'id']);
            $table->timestamp('edited_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('messages', function (Blueprint $table) {
            foreach (['reply_to_message_id', 'quoted_message_id', 'forwarded_from_message_id'] as $field) {
                $table->foreign($field)->references('id')->on('messages')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
