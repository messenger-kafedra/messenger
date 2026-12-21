<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('channel_stats', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('chat_id')->constrained('chats')->cascadeOnDelete();
            $table->date('stat_date');
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unique(['chat_id', 'stat_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('channel_stats');
    }
};
