<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Toko;
use App\Models\Barang;
use Illuminate\Http\Request;
use App\Http\Resources\BarangResource;
use App\Http\Resources\TokoResource;

class TokoController extends Controller
{
    public function index()
    {
        $tokos = Toko::with('user')->get();
        return TokoResource::collection($tokos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'alamat' => 'required|string',
            'status_verifikasi' => 'nullable|boolean',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        $toko = Toko::create($request->all());
        return new TokoResource($toko);
    }

    public function show($id)
    {
        $toko = Toko::with('user')->findOrFail($id);
        return new TokoResource($toko);
    }

    public function update(Request $request, $id)
    {
        $toko = Toko::findOrFail($id);

        // Check ownership - only owner or admin can update
        if ($request->user() && $request->user()->id !== $toko->user_id && $request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Anda tidak memiliki akses untuk mengubah toko ini'
            ], 403);
        }

        $request->validate([
            'nama_toko' => 'sometimes|string|max:255',
            'alamat' => 'sometimes|string',
            'status_verifikasi' => 'sometimes|boolean',
            'latitude' => 'sometimes|numeric',
            'longitude' => 'sometimes|numeric'
        ]);

        $toko->update($request->all());
        return new TokoResource($toko);
    }

    public function destroy($id)
    {
        Toko::destroy($id);
        return response()->json(['message' => 'Toko deleted']);
    }

    // VERIFIKASI PENJUAL
    public function verifikasi($id)
    {
        $toko = Toko::findOrFail($id);
        $toko->update(['status_verifikasi' => 1]);
        return response()->json(['message' => 'Toko verified', 'toko' => new TokoResource($toko)]);
    }
}
