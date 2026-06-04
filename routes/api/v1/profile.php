<?php

use App\Http\Controllers\Api\V1\ProfileController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

Route::prefix('profile')->group(function () {
    Route::get('/', [ProfileController::class, 'show']);
    Route::put('/', [ProfileController::class, 'update'])
        ->middleware([HandlePrecognitiveRequests::class]);
    Route::patch('/tfa', [ProfileController::class, 'toggleTfa']);
});
