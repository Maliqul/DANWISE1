<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Tampilkan form login.
     * Portal ini KHUSUS untuk Admin saja.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    /**
     * Proses Login — Hanya untuk Admin
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $user = Auth::user();

        // Portal admin hanya menerima role 'admin'
        if ($user->role !== 'admin') {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akses ditolak. Portal ini khusus untuk Admin Pusat. Pengurus komunitas silakan login di portal komunitas.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard.index');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Arahkan user ke halaman sesuai role
     */
    private function redirectByRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('dashboard.index');
        }

        Auth::logout();
        return redirect()->route('login')->withErrors([
            'email' => 'Portal ini hanya untuk Admin Pusat.',
        ]);
    }
}
