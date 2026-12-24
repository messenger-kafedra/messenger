<?php

namespace App\Actions\Session;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class GetSessionsAction
{
    public function execute(User $user): Collection
    {

        $tokens = $user->tokens()
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()));

        if ($minutes = config('sanctum.expiration')) {
            $tokens->where('created_at', '>', now()->subMinutes((int) $minutes));
        }

        $sessions = $user->sessions()
            ->whereIn('personal_access_token_id', $tokens->select('id'))
            ->latest()
            ->get();

        return $sessions;
    }
}
