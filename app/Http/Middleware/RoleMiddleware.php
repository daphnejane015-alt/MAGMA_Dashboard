<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Admin can access everything
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Leaders can only access leader routes
        if ($role === 'leader' && $user->role === 'leader') {
            return $next($request);
        }

        // If role doesn't match, deny access
        abort(403, 'Your role does not have access to this page.');
    }
}
