<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\CreateSessionAction;
use App\Actions\Auth\RegisterAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function __invoke(
        RegisterRequest $request,
        RegisterAction $registerAction,
        CreateSessionAction $createSessionAction
    ): JsonResponse {
        return DB::transaction(function () use (
            $request,
            $registerAction,
            $createSessionAction
        ) {
            $user = $registerAction->execute($request->validated());

            $token = $createSessionAction->execute(
                $user,
                $request->userAgent(),
                $request->ip()
            );

            return response()->json([
                'token' => $token,
                'user' => new UserResource($user),
            ], 201);
        });
    }
}
