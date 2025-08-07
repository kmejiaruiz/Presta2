<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::resource('register', RegisterController::class)
        ->only(['index', 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:10,1');

    Route::resource('reset-password', ResetPasswordController::class)
        ->only(['index', 'store']);
});

Route::middleware(['auth', \App\Http\Middleware\LastActivity::class])
    ->group(function () {
        Route::put('password', \App\Http\Controllers\Auth\UpdatePasswordController::class)
            ->name('password.update');

        Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
            ->name('logout');
    });
