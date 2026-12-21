<?php

namespace App\Exceptions\Handlers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ValidationExceptionHandler
{
    public function __invoke(
        ValidationException $exception,
        Request $request
    ): ?JsonResponse {
        if (!$request->routeIs('register')) {
            return null;
        }

        $failed = $exception->validator->failed();

        $status = match (true) {
            collect($failed)->contains(
                fn ($rules) => isset($rules['Required'])
            ) => 400,

            isset($failed['username']['Unique']),
            isset($failed['phone']['Unique']) => 409,

            isset($failed['username']),
            isset($failed['phone']) => 400,

            default => 422,
        };

        return response()->json([
            'message' => $exception->validator->errors()->first(),
            'errors' => $exception->errors(),
        ], $status);
    }
}
