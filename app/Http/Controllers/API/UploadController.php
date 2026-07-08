<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Upload gambar generik (foto profil, gambar produk, dll) berbasis base64,
 * dipakai oleh mobile app (Flutter mengirim XFile yang di-encode base64).
 */
class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        $base64Image = $request->input('image');

        if (strpos($base64Image, 'base64,') !== false) {
            $base64Image = explode('base64,', $base64Image)[1];
        }

        $imageData = base64_decode($base64Image, true);
        if ($imageData === false) {
            return response()->json([
                'success' => false,
                'message' => 'Data gambar tidak valid'
            ], 422);
        }

        $fileName = 'uploads/' . Auth::id() . '_' . time() . '.png';
        Storage::disk('public')->put($fileName, $imageData);

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil diunggah',
            'data' => [
                'url' => Storage::disk('public')->url($fileName)
            ]
        ]);
    }
}
