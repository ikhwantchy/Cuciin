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
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $userRole = $user->role;
        
        // Check if user has required role
        if (!in_array($userRole, $roles)) {
            // Provide helpful error message
            abort(403, "Akses ditolak. Role Anda: {$userRole}, Role yang dibutuhkan: " . implode(', ', $roles));
        }

        return $next($request);
    }
}
