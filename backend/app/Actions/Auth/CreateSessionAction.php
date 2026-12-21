<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateSessionAction
{
    public function execute(
        User $user,
        ?string $deviceInfo,
        ?string $ipAddress
    ): string {
        return DB::transaction(function () use ($user, $deviceInfo, $ipAddress) {
            $token = $user->createToken('messenger');

            $user->sessions()->create([
                'personal_access_token_id' => $token->accessToken->getKey(),
                'device_info' => $deviceInfo,
                'ip_address' => $ipAddress,
                'expires_at' => $token->accessToken->expires_at,
            ]);

            return $token->plainTextToken;
        });
    }
}
