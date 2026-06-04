<?php

use App\Http\Controllers\Api\V1\RoleController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

Route::prefix('roles')->group(function () {
    Route::get('/', [RoleController::class, 'index'])->middleware(['can:manage roles']);
    Route::post('/', [RoleController::class, 'store'])
        ->middleware([HandlePrecognitiveRequests::class, 'can:manage roles']);
    Route::get('/{role}', [RoleController::class, 'show'])->middleware(['can:manage roles']);
    Route::put('/{role}', [RoleController::class, 'update'])
        ->middleware([HandlePrecognitiveRequests::class, 'can:manage roles']);
    Route::delete('/{role}', [RoleController::class, 'destroy'])->middleware(['can:manage roles']);
});
