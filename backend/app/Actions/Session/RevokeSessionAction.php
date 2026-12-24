<?php

namespace App\Actions\Session;

use App\Models\User;

class RevokeSessionAction
{
    public function execute(User $user, string $session): void
    {
        $current = $user->currentAccessToken()->getKey();

        $record = $user->sessions()->findOrFail($session);
        $tokenId = (int) $record->personal_access_token_id;
        abort_if($tokenId === $current, 409, 'Для текущего устройства используйте выход из аккаунта.');

        $user->tokens()->whereKey($tokenId)->delete();

    }
}
