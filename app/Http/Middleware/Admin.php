<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sedang login DAN apakah usertype-nya adalah 'admin'
        if (Auth::check() && Auth::user()->usertype === 'admin') {
            // Jika ya, silakan lanjut (akses diizinkan)
            return $next($request);
        }

        // Jika bukan admin, tendang balik ke halaman dashboard user biasa
        // dengan membawa pesan error.
        return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses admin.');
    }
}