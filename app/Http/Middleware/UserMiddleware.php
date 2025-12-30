<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Cek apakah user bukan admin (user biasa)
        $userRole = Auth::user()->role;
        foreach ($roles as $role) {
            if ($userRole === $role) {
                return $next($request);
            }
        }
        return redirect()->route('homepage')->with('error', 'Anda tidak memiliki akses untuk halaman tersebut');
    }
}