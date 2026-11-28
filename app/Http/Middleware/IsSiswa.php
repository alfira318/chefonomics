<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsSiswa
{
    /**
     * Handle an incoming request.
     * Hanya izinkan akses untuk Siswa.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && strtolower(Auth::user()->role ?? '') === 'siswa') {
            return $next($request);
        }

        if (Auth::check() && strtolower(Auth::user()->role ?? '') === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Halaman ini khusus untuk Siswa.');
        }

        return redirect()->route('guru.dashboard')->with('error', 'Halaman ini khusus untuk Siswa.');
    }
}
