<?php

namespace App\Http\Controllers;

use App\Actions\Profile\UpdateProfileAction;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\ProfileResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {

        return response()->json(new ProfileResource($request->user()));
    }

    public function update(UpdateProfileRequest $request, UpdateProfileAction $action): JsonResponse
    {
        $user = $action->execute($request->user(), $request->validated());

        return response()->json(new ProfileResource($user));
    }
}
