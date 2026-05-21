<?php

namespace App\Http\Controllers\Web\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class BuyerProfileController extends Controller
{
    public function show()
    {
        // TEMPORARY: Use first buyer user for testing if not authenticated
        $user = Auth::user();
        if (!$user) {
            $user = \App\Models\User::where('role', 'buyer')->where('status', 'approved')->first();
        }

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        return view('buyer.profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        // TEMPORARY: Use first buyer user for testing if not authenticated
        $user = Auth::user();
        if (!$user) {
            $user = \App\Models\User::where('role', 'buyer')->where('status', 'approved')->first();
        }

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}
