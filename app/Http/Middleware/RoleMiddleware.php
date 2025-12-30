<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek apakah user memiliki role yang diizinkan
        $userRole = Auth::user()->role;

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // Redirect berdasarkan role
        if ($userRole === 'admin') {
            return redirect()->route('halaman.index')
                ->with('error', 'Anda tidak memiliki akses untuk halaman tersebut');
        } else {
            return redirect()->route('homepage')
                ->with('error', 'Anda tidak memiliki akses untuk halaman tersebut');
        }
    }
}
