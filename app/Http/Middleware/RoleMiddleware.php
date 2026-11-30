<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // klo role ga cocok, ini buat dikirim ke dashboardnya sendiri
        if ($user->role !== $role) {
            return redirect($user->role === 'admin' ? '/admin/dashboard' : '/dashboard');
        }

        return $next($request);
    }
}