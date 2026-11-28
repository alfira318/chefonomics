<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     * Hanya izinkan akses untuk role Administrator.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && strtolower(Auth::user()->role ?? '') === 'admin') {
            return $next($request);
        }

        // Jika Guru mencoba mengakses halaman Admin
        if (Auth::check() && strtolower(Auth::user()->role ?? '') === 'guru') {
            return redirect()->route('guru.dashboard')->with('error', 'Akses ditolak! Halaman ini hanya dapat diakses oleh Administrator.');
        }

        // Jika Siswa mencoba mengakses halaman Admin
        return redirect()->route('dashboard')->with('error', 'Akses ditolak! Halaman ini hanya dapat diakses oleh Administrator.');
    }
}
