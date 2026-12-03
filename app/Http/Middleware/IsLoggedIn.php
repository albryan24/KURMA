<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsLoggedIn
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kalau belum login, arahkan ke form login
        if (Auth::check()) {
            return $next($request);
        }

        return redirect()->guest(route('login'))->with('error', 'Anda harus login terlebih dahulu.');
    }
}

