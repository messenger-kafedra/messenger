<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckUsernameRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class CheckUsernameController extends Controller
{
    public function __invoke(CheckUsernameRequest $request): JsonResponse
    {
        $data = $request->validated();

        $available = User::byUsername($data['username'])->doesntExist();

        return response()->json([
            'available' => $available,
            'message' => $available ? 'Имя пользователя доступно' : 'Это имя пользователя уже занято. Выберите другое',
        ])->header('Cache-Control', 'no-store');
    }
}
