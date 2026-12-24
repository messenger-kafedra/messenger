<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\Auth\LoginService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request, LoginService $service): JsonResponse
    {
        try {
            $result = $service->execute(
                $request->validated('login'),
                $request->validated('password'),
                $request->userAgent(),
                $request->ip()
            );
        } catch (HttpException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getStatusCode());
        }

        return response()->json(['token' => $result['token'], 'user' => new UserResource($result['user'])])
            ->header('Cache-Control', 'no-store');
    }
}
