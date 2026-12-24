<?php

use App\Http\Controllers\Auth\CheckUsernameController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\PersonalAccessToken;

Route::post('/register', RegisterController::class)
    ->middleware('throttle:5,1,register:')
    ->name('register');

Route::get('/user', function (Request $request) {
    abort_unless($request->user()->status === 'active', 403);

    return response()->json(new UserResource($request->user()));
})->middleware('auth:sanctum');

Route::get('/check-username', CheckUsernameController::class)
    ->middleware('throttle:30,1,availability:')
    ->name('check-username');

Route::post('/login', LoginController::class)
    ->middleware('throttle:5,1,login:')
    ->name('api.login');

Route::post('/logout', function (Request $request) {
    $token = $request->user()->currentAccessToken();

    if (! $token instanceof PersonalAccessToken) {
        return response()->json(['message' => 'Требуется токен доступа'], 401);
    }

    $token->delete();

    return response()->noContent();
})->middleware('auth:sanctum')->name('logout');

Route::middleware('auth:sanctum')->prefix('sessions')->group(function () {
    Route::get('/', [SessionController::class, 'index']);
    Route::delete('/{session}', [SessionController::class, 'destroy'])->whereUuid('session');
    Route::delete('/others', [SessionController::class, 'destroyOthers']);
});

Route::get('/profile', [ProfileController::class, 'show'])->middleware('auth:sanctum');
Route::patch('/profile', [ProfileController::class, 'update'])->middleware('auth:sanctum')->name('profile.update');
