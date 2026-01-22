<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleRedirectMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $user = Auth::user();
        $role = $user->roles()->first();

        if (!$role) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'You do not have any assigned role. Contact admin.');
        }

        if (isset($role->status) && $role->status != 1) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Your role is inactive. Contact admin.');
        }

        // REQUIRED PREFIX
        $prefix = strtolower(str_replace(' ', '_', $role->name));

        // CURRENT REQUEST PATH
        $path = trim($request->path(), '/');

        // ALLOW dashboard + all children
        if (str_starts_with($path, $prefix)) {
            return $next($request);
        }

        // ALLOW login routes to avoid loop
        if ($request->is('login') || $request->is('logout')) {
            return $next($request);
        }

        // BLOCK ALL OTHER PREFIXES
        abort(403, 'Unauthorized route for your role.');
    }

}

