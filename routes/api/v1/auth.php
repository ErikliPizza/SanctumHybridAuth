<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

// Authentication routes
Route::group(['prefix' => 'auth'], function () {
    // Token-based authentication (for Electron/API clients)
    Route::post('login', [AuthController::class, 'apiLogin'])->name('api.login');
    Route::post('verify-two-factor', [AuthController::class, 'verifyTwoFactor']);

    // Session-based authentication (for Web/SPA)
    Route::post('login-session', [AuthController::class, 'login'])->name('login');
    Route::post('verify-two-factor-session', [AuthController::class, 'verifyTwoFactorForSpa']);

    // Registration routes (shared)
    Route::post('preregister', [RegisterController::class, 'preRegister']);
    Route::post('register', [RegisterController::class, 'register']);

    // Password reset routes (shared)
    Route::post('password/reset/request', [AuthController::class, 'requestPasswordReset']);
    Route::post('password/reset/apply', [AuthController::class, 'verifyCodeAndResetPassword']);

    // Protected routes (work with both session and token auth via Sanctum)
    Route::group(['middleware' => 'auth:sanctum'], function () {
        // Token-based logout
        Route::post('logout', [AuthController::class, 'apiLogout'])->name('api.logout');
        // Session-based logout
        Route::post('logout-session', [AuthController::class, 'logout'])->name('logout');
        // Get authenticated user (works with both)
        Route::get('me', [AuthController::class, 'me']);
    });
});

