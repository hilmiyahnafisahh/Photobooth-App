<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Aturan login operator:
 * - 1 akun hanya aktif di 1 perangkat. Login di perangkat baru mengeluarkan perangkat lama.
 * - Keluar otomatis jika kiosk tidak dipakai lebih dari 4 jam (cek kegiatan otomatis tidak dihitung).
 */
class OperatorSession
{
    public const IDLE_SECONDS = 4 * 60 * 60;

    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (! $user || $user->isAdmin()) {
            return $next($request);
        }

        if ($user->current_session_id && $user->current_session_id !== $request->session()->getId()) {
            return $this->kick($request, 'Akun ini sedang dipakai di perangkat lain. Login ulang untuk memakai di perangkat ini.');
        }

        $last = (int) $request->session()->get('op_active_at', now()->timestamp);
        if (now()->timestamp - $last > self::IDLE_SECONDS) {
            $user->forceFill(['current_session_id' => null])->save();

            return $this->kick($request, 'Kiosk tidak dipakai lebih dari 4 jam, silakan login lagi.');
        }
        if (! $request->routeIs('kiosk.active')) {
            $request->session()->put('op_active_at', now()->timestamp);
        }

        return $next($request);
    }

    private function kick(Request $request, string $msg)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->expectsJson()
            ? response()->json(['message' => $msg], 401)
            : redirect()->route('login')->withErrors(['email' => $msg]);
    }
}
