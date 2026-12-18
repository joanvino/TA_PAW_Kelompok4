<?php

namespace App\Http\Controllers;

use App\Services\LogAktivitasAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->onlyInput('email');
        }

        if (Auth::user()->role !== 'admin') {
            Auth::logout();

            return back()
                ->withErrors([
                    'email' => 'Akses ditolak. Hanya admin yang dapat masuk.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        LogAktivitasAdminService::catat(
            Auth::user(),
            'LOGIN',
            'Autentikasi',
            null,
            'Admin berhasil login'
        );

        return redirect()->intended(route('pesanan.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            LogAktivitasAdminService::catat(
                Auth::user(),
                'LOGOUT',
                'Autentikasi',
                null,
                'Admin berhasil logout'
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
