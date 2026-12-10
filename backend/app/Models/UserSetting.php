<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSetting extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'theme',
        'last_seen_visibility',
        'who_can_message',
        'notify_site',
        'notify_email',
        'notify_push',
        'notify_new_messages',
        'notify_mentions',
        'notify_replies',
        'two_factor_enabled',
    ];

    protected function casts(): array
    {
        return [
            'notify_site' => 'boolean',
            'notify_email' => 'boolean',
            'notify_push' => 'boolean',
            'notify_new_messages' => 'boolean',
            'notify_mentions' => 'boolean',
            'notify_replies' => 'boolean',
            'two_factor_enabled' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
