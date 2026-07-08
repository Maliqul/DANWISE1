<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SellerQrisController extends Controller
{
    private function myToko()
    {
        $toko = Auth::user()->toko;
        abort_unless($toko, 404, 'Toko belum terdaftar untuk akun ini');
        return $toko;
    }

    /**
     * Ambil gambar QRIS milik toko seller yang sedang login.
     */
    public function show()
    {
        $toko = $this->myToko();

        return response()->json([
            'success' => true,
            'message' => 'QRIS berhasil diambil',
            'data' => [
                'qris_image' => $toko->qris_image
                    ? Storage::disk('public')->url($toko->qris_image)
                    : null
            ]
        ]);
    }

    /**
     * Upload/ganti gambar QRIS toko (base64).
     */
    public function store(Request $request)
    {
        $toko = $this->myToko();

        $request->validate([
            'qris_image' => 'required|string',
        ]);

        $base64Image = $request->input('qris_image');
        if (strpos($base64Image, 'base64,') !== false) {
            $base64Image = explode('base64,', $base64Image)[1];
        }

        $imageData = base64_decode($base64Image, true);
        if ($imageData === false) {
            return response()->json([
                'success' => false,
                'message' => 'Data gambar QRIS tidak valid'
            ], 422);
        }

        if ($toko->qris_image) {
            Storage::disk('public')->delete($toko->qris_image);
        }

        $fileName = 'qris/' . $toko->id . '_' . time() . '.png';
        Storage::disk('public')->put($fileName, $imageData);
        $toko->update(['qris_image' => $fileName]);

        return response()->json([
            'success' => true,
            'message' => 'QRIS berhasil diunggah',
            'data' => [
                'qris_image' => Storage::disk('public')->url($fileName)
            ]
        ]);
    }

    /**
     * Hapus gambar QRIS toko.
     */
    public function destroy()
    {
        $toko = $this->myToko();

        if ($toko->qris_image) {
            Storage::disk('public')->delete($toko->qris_image);
            $toko->update(['qris_image' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'QRIS berhasil dihapus',
            'data' => []
        ]);
    }
}
