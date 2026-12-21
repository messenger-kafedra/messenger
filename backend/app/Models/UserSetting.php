<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSetting extends Model
{
    use HasFactory;

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'theme',
        'notifications_enabled',
        'sound_enabled',
        'notify_site',
        'email_notifications',
        'push_enabled',
        'notify_new_messages',
        'notify_mentions',
        'notify_replies',
        'privacy_last_seen',
        'privacy_messages',
    ];

    protected function casts(): array
    {
        return [
            'notifications_enabled' => 'boolean',
            'sound_enabled' => 'boolean',
            'notify_site' => 'boolean',
            'email_notifications' => 'boolean',
            'push_enabled' => 'boolean',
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
