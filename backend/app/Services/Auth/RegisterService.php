<?php

namespace App\Services\Auth;

use App\Actions\Auth\CreateSessionAction;
use App\Actions\Auth\RegisterAction;
use Illuminate\Support\Facades\DB;

class RegisterService
{
    public function __construct(private RegisterAction $action, private CreateSessionAction $sessions) {}

    public function execute(array $data, ?string $device, ?string $ip): array
    {
        return DB::transaction(function () use ($data, $device, $ip) {
            $user = $this->action->execute($data);
            $token = $this->sessions->execute($user, $device, $ip);

            return ['user' => $user, 'token' => $token];
        });
    }
}
