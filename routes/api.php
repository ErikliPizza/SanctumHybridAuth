<?php

use App\Http\Controllers\Api\V1\DepartmentController;
use App\Http\Controllers\Api\V1\PermissionController;
use App\Http\Controllers\Api\V1\RoleController;
use App\Http\Controllers\Api\V1\TreatController;
use Illuminate\Support\Facades\Route;

Route::group([], function () {

    // Authentication routes
    require __DIR__ . '/api/v1/auth.php';
    require __DIR__ . '/api/v1/profile.php';

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('treats', [TreatController::class, 'getTreats'])->middleware(['can:view treats']);
        Route::apiResource('departments', DepartmentController::class);

        Route::apiResource('roles', RoleController::class);

        Route::prefix('roles/{role}')->group(function () {
            Route::post('/permissions', [RoleController::class, 'attach']);
            Route::delete('/permissions/{permission}', [RoleController::class, 'detach']);
        });

        Route::apiResource('permissions', PermissionController::class);
    });



})->middleware(['api']);