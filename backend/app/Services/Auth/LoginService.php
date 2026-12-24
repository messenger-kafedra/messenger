<?php

namespace App\Services\Auth;

use App\Actions\Auth\CreateSessionAction;
use App\Actions\Auth\LoginAction;
use Illuminate\Support\Facades\DB;

class LoginService
{
    public function __construct(private LoginAction $action, private CreateSessionAction $sessions) {}

    public function execute(string $login, string $password, ?string $device, ?string $ip): array
    {
        return DB::transaction(function () use ($login, $password, $device, $ip) {
            $user = $this->action->execute($login, $password);
            $token = $this->sessions->execute($user, $device, $ip);

            return ['user' => $user, 'token' => $token];
        });
    }
}
