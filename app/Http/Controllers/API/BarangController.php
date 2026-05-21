<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Http\Resources\BarangResource;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('toko')->get();
        return BarangResource::collection($barangs);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'toko_id' => 'required|exists:tokos,id',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|string'
        ]);

        $barang = Barang::create($request->all());
        return new BarangResource($barang);
    }

    public function show($id)
    {
        $barang = Barang::with('toko')->findOrFail($id);
        return new BarangResource($barang);
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::with('toko')->findOrFail($id);

        // Check ownership - only owner of the store or admin can update
        if ($request->user() && $request->user()->id !== $barang->toko->user_id && $request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Anda tidak memiliki akses untuk mengubah barang ini'
            ], 403);
        }

        $request->validate([
            'nama_barang' => 'sometimes|string|max:255',
            'harga' => 'sometimes|numeric|min:0',
            'deskripsi' => 'sometimes|string',
            'stok' => 'sometimes|integer|min:0',
            'gambar' => 'sometimes|string'
        ]);

        $barang->update($request->all());
        return new BarangResource($barang);
    }

    public function destroy($id)
    {
        Barang::destroy($id);
        return response()->json(['message' => 'Barang deleted']);
    }
}
