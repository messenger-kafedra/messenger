<?php

namespace App\Exceptions\Handlers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegistrationConflictHandler
{
    public function __invoke(UniqueConstraintViolationException $e, Request $request): ?JsonResponse
    {
        if (! $request->routeIs('register', 'profile.update')) {
            return null;
        }

        $detail = $e->errorInfo[2] ?? '';
        foreach ([
            'users_username_lower_unique' => 'username',
            'users_username_unique' => 'username',
            'users_phone_unique' => 'phone',
        ] as $constraint => $field) {
            if (str_contains($detail, '"'.$constraint.'"')) {
                $message = $field === 'phone'
                    ? 'Этот номер телефона уже используется в другом аккаунте'
                    : 'Это имя пользователя уже занято. Выберите другое';

                return response()->json(['message' => $message, 'errors' => [$field => [$message]]], 409);
            }
        }

        return null;
    }
}
