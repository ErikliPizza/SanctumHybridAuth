<?php

use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index'])->middleware(['can:view users']);
    Route::post('/', [UserController::class, 'store'])
        ->middleware([HandlePrecognitiveRequests::class, 'can:create users']);
    Route::get('/{user}', [UserController::class, 'show'])->middleware(['can:view users']);
    Route::put('/{user}', [UserController::class, 'update'])
        ->middleware([HandlePrecognitiveRequests::class, 'can:edit users']);
    Route::delete('/{user}', [UserController::class, 'destroy'])->middleware(['can:delete users']);
});
