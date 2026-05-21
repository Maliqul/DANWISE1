<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Toko;
use Illuminate\Support\Facades\DB;

class BuyerTokoController extends Controller
{
    /**
     * Get nearby stores based on location
     * 
     * Mencari toko berdasarkan lokasi (latitude & longitude) dengan radius tertentu.
     * Menggunakan Haversine formula untuk menghitung jarak.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function nearby(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'nullable|numeric|min:0.1|max:50', // radius in km, default 5km
        ]);

        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $radius = $request->radius ?? 5; // default 5 km

        // Haversine formula untuk menghitung jarak
        $tokos = Toko::select('tokos.*')
            ->selectRaw(
                '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                [$latitude, $longitude, $latitude]
            )
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('status_verifikasi', true) // Hanya toko yang sudah terverifikasi
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->with(['user', 'barangs'])
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar toko terdekat berhasil diambil',
            'data' => [
                'tokos' => $tokos,
                'user_location' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                ],
                'radius_km' => $radius,
                'total' => $tokos->count()
            ]
        ]);
    }

    /**
     * Get all verified stores
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $tokos = Toko::where('status_verifikasi', true)
            ->with(['user', 'barangs'])
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar toko berhasil diambil',
            'data' => [
                'tokos' => $tokos,
                'total' => $tokos->count()
            ]
        ]);
    }

    /**
     * Get store detail by ID
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $toko = Toko::with(['user', 'barangs'])
            ->where('status_verifikasi', true)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail toko berhasil diambil',
            'data' => [
                'toko' => $toko
            ]
        ]);
    }
}
