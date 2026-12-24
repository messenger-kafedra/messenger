<?php

use App\Http\Controllers\Auth\CheckUsernameController;
use App\Http\Controllers\Auth\CurrentUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureActiveUser;
use Illuminate\Support\Facades\Route;

Route::post('/register', RegisterController::class)
    ->middleware('throttle:5,1,register:')
    ->name('register');

Route::get('/check-username', CheckUsernameController::class)
    ->middleware('throttle:30,1,availability:')
    ->name('check-username');

Route::post('/login', LoginController::class)
    ->middleware('throttle:5,1,login:')
    ->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', LogoutController::class)->name('logout');

    Route::middleware(EnsureActiveUser::class)->group(function () {
        Route::get('/user', CurrentUserController::class);
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/sessions', [SessionController::class, 'index']);
        Route::delete('/sessions/others', [SessionController::class, 'destroyOthers']);
        Route::delete('/sessions/{session}', [SessionController::class, 'destroy'])->whereUuid('session');
    });
});
