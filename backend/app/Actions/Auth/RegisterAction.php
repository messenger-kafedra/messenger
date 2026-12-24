<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterAction
{
    public function execute(array $data): User
    {
        $user = User::create([
            'first_name' => $data['name'],
            'last_name' => $data['last_name'] ?? null,
            'username' => $data['username'],
            'phone' => $data['phone'],
            'password_hash' => Hash::make($data['password']),
        ]);

        $user->settings()->create();

        return $user;

    }
}
