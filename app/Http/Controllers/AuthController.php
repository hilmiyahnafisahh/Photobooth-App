<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($cred + ['is_active' => true], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email/password salah atau akun nonaktif.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        // Admin selalu ke dashboard; operator ke kiosk foto
        return Auth::user()->isAdmin() ? redirect()->route('admin.dashboard') : redirect()->intended(route('kiosk'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
