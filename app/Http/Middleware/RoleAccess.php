<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleAccess
{
    public function handle(Request $request, Closure $next)
    {
        $prefix = $request->route('role_prefix');
        $user = auth()->user();

        if (!$user) {
            abort(401, 'Unauthorized');
        }

        // get user's first role name
        $userRole = $user->getRoleNames()->first();

        // compare prefix with role
        if ($prefix !== $userRole) {
            abort(403, 'Unauthorized route access.');
        }

        return $next($request);
    }
}
