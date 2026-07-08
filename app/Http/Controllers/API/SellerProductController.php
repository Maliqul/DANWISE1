<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;

class SellerProductController extends Controller
{
    /**
     * Ambil toko milik seller yang sedang login, atau gagal 404
     * jika akun ini belum punya toko (seharusnya selalu ada,
     * dibuat otomatis saat register).
     */
    private function myToko()
    {
        $toko = Auth::user()->toko;
        abort_unless($toko, 404, 'Toko belum terdaftar untuk akun ini');
        return $toko;
    }

    public function index()
    {
        $toko = $this->myToko();

        $barangs = Barang::where('toko_id', $toko->id)->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil',
            'data' => $barangs
        ]);
    }

    public function store(Request $request)
    {
        $toko = $this->myToko();

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'nullable|integer|min:0',
            'kategori' => 'nullable|string|max:255',
            'gambar' => 'nullable|string',
            'is_published' => 'nullable|boolean',
        ]);

        $barang = Barang::create([
            'toko_id' => $toko->id,
            'nama_barang' => $request->nama_barang,
            'deskripsi' => $request->deskripsi ?? '',
            'harga' => $request->harga,
            'stok' => $request->stok ?? 0,
            'kategori' => $request->kategori ?? '',
            'gambar' => $request->gambar,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $barang
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $toko = $this->myToko();
        $barang = Barang::where('toko_id', $toko->id)->findOrFail($id);

        $request->validate([
            'nama_barang' => 'sometimes|required|string|max:255',
            'deskripsi' => 'sometimes|nullable|string',
            'harga' => 'sometimes|required|numeric|min:0',
            'stok' => 'sometimes|integer|min:0',
            'kategori' => 'sometimes|nullable|string|max:255',
            'gambar' => 'sometimes|nullable|string',
            'is_published' => 'sometimes|boolean',
        ]);

        $barang->update($request->only([
            'nama_barang', 'deskripsi', 'harga', 'stok', 'kategori', 'gambar', 'is_published'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data' => $barang->fresh()
        ]);
    }

    public function destroy($id)
    {
        $toko = $this->myToko();
        $barang = Barang::where('toko_id', $toko->id)->findOrFail($id);
        $barang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus',
            'data' => []
        ]);
    }
}
