<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HandleCors
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Allowed frontend origins
        $allowedOrigins = [
            'http://localhost:5173', // Vite default
            'http://localhost',
            'http://localhost:8080',   // Your React project
        ];

        $origin = $request->headers->get('origin');

        if ($origin && in_array($origin, $allowedOrigins)) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
            $response->headers->set('Access-Control-Allow-Credentials', 'true');
        }

        // Preflight OPTIONS
        if ($request->getMethod() === 'OPTIONS') {
            return response('', 200)
                ->withHeaders($response->headers->all());
        }

        return $response;
    }
}
