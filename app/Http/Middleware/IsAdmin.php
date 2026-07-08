<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Middleware ini memastikan hanya Admin Pusat yang dapat mengakses
     * halaman dashboard admin. Komunitas akan dialihkan ke portal mereka sendiri.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'admin') {
            // Jika komunitas mencoba akses dashboard admin, arahkan ke portal komunitas
            if ($user->role === 'komunitas') {
                return redirect()->route('komunitas.overview')
                    ->with('error', 'Akses ditolak. Anda diarahkan ke portal komunitas Anda.');
            }

            // Untuk role lain (buyer, seller), kembalikan ke halaman login
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden - Admin only'
                ], 403);
            }

            return redirect()->route('login')->with('error', 'Akses ditolak. Hanya Admin Pusat yang diizinkan.');
        }

        return $next($request);
    }
}
