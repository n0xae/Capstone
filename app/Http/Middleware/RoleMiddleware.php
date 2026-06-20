<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;
        $roles = explode('|', $role);

        if (!in_array($userRole, $roles)) {
            abort(403, 'Unauthorized access. Your role: ' . $userRole);
        }

        return $next($request);
    }
}