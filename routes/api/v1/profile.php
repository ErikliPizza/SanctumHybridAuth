<?php

use App\Http\Controllers\Api\V1\ProfileController;
use Illuminate\Support\Facades\Route;

// Profile routes (protected)
Route::group(['prefix' => 'profile', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [ProfileController::class, 'show'])->name('api.profile.show');
    Route::put('/', [ProfileController::class, 'update'])->name('api.profile.update');
    Route::patch('/', [ProfileController::class, 'update'])->name('api.profile.update');
});

