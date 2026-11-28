<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsGuru
{
    /**
     * Handle an incoming request.
     * Izinkan akses untuk Guru dan Administrator (supervisor).
     * Siswa dilarang keras mengakses.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && in_array(strtolower(Auth::user()->role ?? ''), ['guru', 'admin'])) {
            return $next($request);
        }

        // Jika Siswa mencoba mengakses halaman khusus Guru
        return redirect()->route('dashboard')->with('error', 'Akses ditolak! Halaman ini hanya dapat diakses oleh Guru.');
    }
}
