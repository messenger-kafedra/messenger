<?php

namespace App\Actions\Session;

use App\Models\User;

class RevokeOtherSessionsAction
{
    public function execute(User $user): void
    {
        $current = $user->currentAccessToken()->getKey();

        $ids = $user->sessions()->select('personal_access_token_id');

        $user->tokens()->whereIn('id', $ids)->where('id', '!=', $current)->delete();

    }
}
