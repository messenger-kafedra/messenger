<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasUuids, Notifiable;

    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'phone',
        'email',
        'password_hash',
        'avatar_url',
        'bio',
        'presence_status',
        'last_seen',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_seen' => 'datetime',
            'password_hash' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function scopeByUsername(\Illuminate\Database\Eloquent\Builder $query, string $username): void
    {
        $query->whereRaw('LOWER(username) = LOWER(?)', [$username]);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(UserSession::class);
    }

    public function settings(): HasOne
    {
        return $this->hasOne(UserSetting::class);
    }

    public function chats(): BelongsToMany
    {
        return $this->belongsToMany(Chat::class, 'chat_members')
            ->using(ChatMember::class)
            ->withPivot([
                'id',
                'role',
                'unread_count',
                'is_pinned',
                'is_archived',
                'joined_at',
                'can_send_messages',
            ])
            ->withTimestamps();
    }

    public function chatMembers(): HasMany
    {
        return $this->hasMany(ChatMember::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(UserContact::class, 'user_id');
    }

    public function filedComplaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'reporter_id');
    }

    public function receivedComplaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'reported_user_id');
    }
}
