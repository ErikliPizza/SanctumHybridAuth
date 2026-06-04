<?php

use App\Http\Controllers\Api\V1\DistrictController;
use Illuminate\Support\Facades\Route;

Route::prefix('districts')->group(function () {
    Route::get('/', [DistrictController::class, 'index']);
    Route::get('/{district}', [DistrictController::class, 'show']);
});
