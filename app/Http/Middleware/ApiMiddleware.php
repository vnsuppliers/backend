<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Example 1: Restrict by allowed origins (CORS-like check)
        $allowedOrigins = [
            'http://localhost:5173',
            'http://localhost/elitevet-tech',
        ];

        $origin = $request->headers->get('Origin');

        if ($origin && !in_array($origin, $allowedOrigins)) {
            return response()->json([
                'status'  => 403,
                'success' => false,
                'message' => 'Forbidden: Unauthorized request source',
            ], 403);
        }

        // Example 2: Require API token in header (optional)
        if (!$request->hasHeader('Authorization') || $request->header('Authorization') !== 'Bearer YOUR_SECRET_KEY') {
            return response()->json([
                'status'  => 403,
                'success' => false,
                'message' => 'Forbidden: Invalid or missing API key',
            ], 403);
        }

        return $next($request);
    }
}
