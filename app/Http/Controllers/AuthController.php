<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('welcome');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nim'      => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Cek login via NIM (Mahasiswa / Asprak)
        $authenticated = Auth::attempt([
            'nim'          => $request->nim,
            'password'     => $request->password,
            'status_aktif' => true,
        ], $request->boolean('remember'));

        // Fallback via Username / NIP (Admin / Dosen)
        if (! $authenticated) {
            $authenticated = Auth::attempt([
                'username'     => $request->nim,
                'password'     => $request->password,
                'status_aktif' => true,
            ], $request->boolean('remember'));
        }

        if ($authenticated) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'nim' => 'NIM/Username atau password salah, atau akun tidak aktif.',
        ])->onlyInput('nim');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}