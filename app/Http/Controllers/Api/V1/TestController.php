<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class TestController extends Controller
{
    /**
     * Health check endpoint for testing server deployment
     *
     * @return JsonResponse
     */
    public function healthCheck(): JsonResponse
    {
        try {
            // Test database connection
            DB::connection()->getPdo();
            $dbStatus = 'connected';
        } catch (\Exception $e) {
            $dbStatus = 'disconnected';
        }

        return Response::json([
            'status' => 'success',
            'message' => 'Server is running correctly',
            'timestamp' => now()->toIso8601String(),
            'server_time' => now()->format('Y-m-d H:i:s'),
            'timezone' => config('app.timezone'),
            'environment' => config('app.env'),
            'database' => [
                'status' => $dbStatus,
                'connection' => config('database.default'),
            ],
            'version' => [
                'php' => PHP_VERSION,
                'laravel' => app()->version(),
            ],
        ], 200);
    }
}
