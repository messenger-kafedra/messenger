<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckUsernameController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => ['bail', 'required', 'string', 'regex:/\A[A-Za-z0-9_]{2,50}\z/'],
        ], [
            'username.required' => 'Заполните все обязательные поля',
            'username' => 'Username должен содержать от 2 до 50 символов. Используйте латинские буквы, цифры и нижнее подчеркивание',
        ]);

        $available = User::byUsername($data['username'])->doesntExist();

        return response()->json([
            'available' => $available,
            'message' => $available ? 'Имя пользователя доступно' : 'Это имя пользователя уже занято. Выберите другое',
        ])->header('Cache-Control', 'no-store');
    }
}
