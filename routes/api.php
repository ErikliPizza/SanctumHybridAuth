<?php

use App\Http\Controllers\Api\V1\TestController;
use Illuminate\Support\Facades\Route;

Route::group([], function () {
    // Public health check endpoint for testing server deployment
    Route::get('health-check', [TestController::class, 'healthCheck']);

    require __DIR__.'/api/v1/auth.php';

    Route::middleware(['auth:sanctum'])->group(function () {
        require __DIR__.'/api/v1/roles.php';
        require __DIR__.'/api/v1/permissions.php';
        require __DIR__.'/api/v1/users.php';
        require __DIR__.'/api/v1/profile.php';
        require __DIR__.'/api/v1/cities.php';
        require __DIR__.'/api/v1/districts.php';
    });

})->middleware(['api']);
