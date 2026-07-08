<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsKomunitas
{
    /**
     * Hanya izinkan user dengan role = 'komunitas'.
     * Jika bukan, redirect ke halaman login.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Belum login
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Role bukan komunitas
        if ($user->role !== 'komunitas') {
            return redirect()->route('login')->with('error', 'Akses ditolak. Halaman ini khusus Pengurus Komunitas.');
        }

        return $next($request);
    }
}
