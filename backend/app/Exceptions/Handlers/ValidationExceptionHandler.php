<?php

namespace App\Exceptions\Handlers;

use App\Rules\UniqueUsername;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ValidationExceptionHandler
{
    public function __invoke(
        ValidationException $exception,
        Request $request
    ): ?JsonResponse {
        if (!$request->routeIs('register', 'check-username', 'api.login')) {
            return null;
        }

        $failed = $exception->validator->failed();

        $status = match (true) {
            $request->routeIs('api.login') => 400,
            collect($failed)->contains(
                fn ($rules) => isset($rules['Required'])
            ) => 400,

            isset($failed['username'][UniqueUsername::class]),
            isset($failed['phone']['Unique']) => 409,

            isset($failed['username']),
            isset($failed['phone']) => 400,

            default => 422,
        };

        return response()->json([
            'message' => $status === 409
                ? (isset($failed['phone']['Unique']) ? $exception->errors()['phone'][0] : $exception->errors()['username'][0])
                : $exception->validator->errors()->first(),
            'errors' => $exception->errors(),
        ], $status);
    }
}
