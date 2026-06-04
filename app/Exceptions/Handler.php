<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Register exception handlers for Laravel 11's withExceptions callback.
     *
     * @param Exceptions $exceptions
     * @return void
     */
    public static function registerHandlers(Exceptions $exceptions): void
    {
        // ValidationException handler
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                $errors = $e->errors();
                $firstError = collect($errors)->flatten()->first();
                $message = $firstError ?? 'Validation failed';

                $response = response()->notifyError(
                    message: $message,
                    errors: $errors,
                    status: $e->status
                );

                if ($request->isAttemptingPrecognition()) {
                    $response->headers->set('Precognition', 'true');
                }

                return $response;
            }
        });

        // ModelNotFoundException handler
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->notifyNotFound(
                    message: 'Resource not found',
                    errors: ['The requested resource could not be found.']
                );
            }
        });

        // NotFoundHttpException handler
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->notifyNotFound(
                    message: 'Endpoint not found',
                    errors: ['The requested endpoint does not exist.']
                );
            }
        });

        // AuthenticationException handler
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->notifyError(
                    message: 'Unauthenticated',
                    errors: ['You need to be logged in to perform this action.'],
                    status: 401
                );
            }
        });

        // HttpException handler — preserves status code and headers from abort() calls
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                $status = $e->getStatusCode();
                $headers = $e->getHeaders();

                if ($request->isAttemptingPrecognition()) {
                    $headers['Precognition'] = 'true';
                }

                if ($status < 400) {
                    return response()->noContent($status, $headers);
                }

                return response()->notifyError(
                    message: $e->getMessage() ?: 'Error',
                    errors: [config('app.debug') ? $e->getMessage() : 'An unexpected error occurred.'],
                    status: $status
                )->withHeaders($headers);
            }
        });

        // Default exception handler for all other exceptions
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->notifyError(
                    message: 'Server Error',
                    errors: [config('app.debug') ? $e->getMessage() : 'An unexpected error occurred.'],
                    status: 500
                );
            }
        });
    }
}
