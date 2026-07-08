<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Toko;

class AuthController extends Controller
{
    /**
     * Register new buyer or seller
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:30',
            'role' => 'nullable|in:buyer,seller',
            'store_name' => 'required_if:role,seller|nullable|string|max:255',
        ]);

        $role = $request->input('role', 'buyer');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => $role,
            'status' => 'pending',
        ]);

        if ($role === 'seller') {
            Toko::create([
                'user_id' => $user->id,
                'nama_toko' => $request->store_name ?: 'Toko ' . $user->name,
                'status_verifikasi' => true,
            ]);
            $user->load('toko');
        }

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil, menunggu persetujuan admin',
            'data' => [
                'user' => $user
            ]
        ], 201);
    }

    /**
     * Login user
     * 
     * Check if user is approved before allowing login.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        $user = Auth::user();

        // Check if user is approved
        if (!$user->isApproved()) {
            Auth::logout();
            return response()->json([
                'success' => false,
                'message' => 'Akun belum disetujui admin'
            ], 403);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'user' => $user
            ]
        ]);
    }
}


