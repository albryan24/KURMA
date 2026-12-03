<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsGuest
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kalau sudah login, arahkan ke beranda (tidak boleh akses login/register lagi)
        if (Auth::check()) {
            return redirect()->route('home')->with('error', 'Anda sudah login. Tidak bisa akses halaman ini lagi.');
        }

        return $next($request);
    }
}

