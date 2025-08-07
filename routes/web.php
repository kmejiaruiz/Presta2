<?php

use App\Http\Controllers\Dashboard\ActivityController;
use App\Http\Controllers\Dashboard\CashCountController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\LoanController;
use App\Http\Controllers\Dashboard\LoanPaymentController;
use App\Http\Controllers\Dashboard\LoanUserController;
use App\Http\Controllers\Dashboard\LogController;
use App\Http\Controllers\Dashboard\MediaController;
use App\Http\Controllers\Dashboard\PaymentController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Middleware\LastActivity;
use Illuminate\Support\Facades\Route;

Route::redirect('/', 'dashboard');

Route::prefix('dashboard')
    ->name('dashboard.')
    ->middleware(['auth', LastActivity::class])
    ->group(function () {
        Route::get('/', DashboardController::class)->name('index');

        Route::resource('/users', UserController::class);

        Route::resource('/profile', ProfileController::class)
            ->only(['index', 'update']);

        Route::resource('/clients', \App\Http\Controllers\Dashboard\ClientController::class);

        Route::resource('clients.loans', \App\Http\Controllers\Dashboard\ClientLoanController::class);

        Route::resource('loans', LoanController::class)
            ->only(['index']);

        Route::resource('loans.payments', LoanPaymentController::class)
            ->only(['update']);

        Route::resource('loans.users', LoanUserController::class)
            ->only(['store', 'destroy']);

        Route::resource('media', MediaController::class)
            ->only(['store', 'destroy']);

        Route::resource('roles', RoleController::class)
            ->only(['index', 'store']);

        Route::resource('payments', PaymentController::class)
            ->only(['index']);

        Route::put('roles', [RoleController::class, 'update'])
            ->name('roles.update');

        Route::resource('activity', ActivityController::class);

        Route::get('logs', LogController::class)
            ->name('logs.index');

        Route::resource('cash-count', CashCountController::class)
            ->only(['index', 'store', 'create', 'show']);
    });

require __DIR__.'/auth.php';
