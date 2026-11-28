<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsGuest
{
    /**
     * Handle an incoming request.
     * Jika user sudah login, arahkan ke dashboard masing-masing role.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $role = strtolower(Auth::user()->role ?? 'siswa');
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'guru') {
                return redirect()->route('guru.dashboard');
            }
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
