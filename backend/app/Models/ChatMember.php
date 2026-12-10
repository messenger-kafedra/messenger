<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMember extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'chat_id',
        'user_id',
        'role',
        'unread_count',
        'is_pinned',
        'is_archived',
        'notifications_enabled',
        'can_send_messages',
    ];

    protected function casts(): array
    {
        return [
            'unread_count' => 'integer',
            'is_pinned' => 'boolean',
            'is_archived' => 'boolean',
            'notifications_enabled' => 'boolean',
            'can_send_messages' => 'boolean',
        ];
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
