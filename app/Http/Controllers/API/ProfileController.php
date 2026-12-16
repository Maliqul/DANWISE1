<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Profile generik untuk semua role (seller, admin, komunitas).
 * Untuk buyer, mobile app memakai BuyerProfileController (/api/buyer/profile).
 */
class ProfileController extends Controller
{
    public function show()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data profil berhasil diambil',
            'data' => [
                'user' => Auth::user()
            ]
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id)
            ],
            'phone' => 'sometimes|nullable|string|max:30',
            'profile_picture' => 'sometimes|nullable|string',
            'password' => 'sometimes|nullable|string|min:8|confirmed',
        ]);

        $updateData = $request->only(['name', 'email', 'phone', 'profile_picture']);

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        if ($user->isSeller()) {
            $tokoData = [];
            if ($request->has('map_active')) {
                $tokoData['map_active'] = (int)$request->map_active;
            }
            if ($request->has('latitude')) {
                $tokoData['latitude'] = $request->latitude;
            }
            if ($request->has('longitude')) {
                $tokoData['longitude'] = $request->longitude;
            }
            
            if (!empty($tokoData) && $user->toko) {
                $user->toko->update($tokoData);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => [
                'user' => $user->fresh()
            ]
        ]);
    }
}
