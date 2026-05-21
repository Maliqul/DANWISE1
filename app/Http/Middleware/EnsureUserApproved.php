<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserApproved
{
    /**
     * Handle an incoming request.
     * 
     * Check if authenticated user has approved status.
     * Return 403 if user is not approved.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->isApproved()) {
            // For API requests, return JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun belum disetujui admin'
                ], 403);
            }

            // For web requests, redirect with error message
            return redirect('/')->with('error', 'Akun belum disetujui admin. Silakan tunggu persetujuan dari admin.');
        }

        return $next($request);
    }
}
