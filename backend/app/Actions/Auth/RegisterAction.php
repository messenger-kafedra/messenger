<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegisterAction
{
    public function execute(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'first_name' => $data['name'],
                'last_name' => $data['last_name'] ?? null,
                'username' => $data['username'],
                'phone' => $data['phone'],
                'password_hash' => \Illuminate\Support\Facades\Hash::make($data['password']),
            ]);

            $user->settings()->create();

            return $user;
        });
    }
}
