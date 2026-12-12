<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Akun yang dinonaktifkan admin langsung keluar, walau sedang login. */
class EnsureActive
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->getAttribute('is_active') !== null && ! Auth::user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $request->expectsJson()
                ? response()->json(['message' => 'Akun dinonaktifkan. Silakan hubungi admin.'], 401)
                : redirect()->route('login')->withErrors(['email' => 'Akun dinonaktifkan. Silakan hubungi admin.']);
        }

        return $next($request);
    }
}
