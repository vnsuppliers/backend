<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $exception)
    {
        /* ================= API REQUESTS (UNCHANGED) ================= */
        if ($request->is('api/*')) {

            if ($exception instanceof AuthenticationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            if ($exception instanceof NotFoundHttpException) {
                return response()->json([
                    'success' => false,
                    'message' => 'API endpoint not found'
                ], 404);
            }

            if ($exception instanceof HttpExceptionInterface) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage() ?: 'API error'
                ], $exception->getStatusCode());
            }

            return response()->json([
                'success' => false,
                'message' => 'Internal server error'
            ], 500);
        }

        /* ================= WEB REQUESTS ================= */

        // allow real errors in local
        if (config('app.debug')) {
            return parent::render($request, $exception);
        }

        // Custom error pages only when debug = false
        if ($exception instanceof HttpExceptionInterface) {
            $statusCode = $exception->getStatusCode();

            if (view()->exists("errors.$statusCode")) {
                return response()->view("errors.$statusCode", [], $statusCode);
            }
        }

        // Only real production 500
        return response()->view("errors.500", [], 500);
    }
    

}
