<?php

namespace App\Http\Controllers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController
{
    public function show(Request $request): JsonResponse
    {
        abort_unless($request->user()->status === 'active', 403);

        return response()->json($request->user()->only([
            'id', 'first_name', 'last_name', 'username', 'bio',
            'avatar_url', 'phone', 'email', 'email_verified_at',
        ]));
    }
}
