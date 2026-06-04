<?php

use App\Http\Controllers\Api\V1\PermissionController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

Route::prefix('permissions')->group(function () {
    Route::get('/', [PermissionController::class, 'index'])->middleware(['can:manage permissions']);
    Route::post('/', [PermissionController::class, 'store'])
        ->middleware([HandlePrecognitiveRequests::class, 'can:manage permissions']);
    Route::get('/{permission}', [PermissionController::class, 'show'])->middleware(['can:manage permissions']);
    Route::put('/{permission}', [PermissionController::class, 'update'])
        ->middleware([HandlePrecognitiveRequests::class, 'can:manage permissions']);
    Route::delete('/{permission}', [PermissionController::class, 'destroy'])->middleware(['can:manage permissions']);
});
