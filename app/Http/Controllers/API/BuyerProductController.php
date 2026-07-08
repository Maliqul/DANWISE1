<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;

class BuyerProductController extends Controller
{
    /**
     * Get all published products (home feed, semua toko).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $barangs = Barang::where('is_published', true)
            ->where('stok', '>', 0)
            ->with(['toko'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil',
            'data' => [
                'barangs' => $barangs,
                'total' => $barangs->count()
            ]
        ]);
    }

    /**
     * Get product detail by ID
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $barang = Barang::with(['toko.user'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil',
            'data' => [
                'barang' => $barang
            ]
        ]);
    }

    /**
     * Get products by store ID
     * 
     * @param int $tokoId
     * @return \Illuminate\Http\JsonResponse
     */
    public function byStore($tokoId)
    {
        $barangs = Barang::where('toko_id', $tokoId)
            ->where('is_published', true)
            ->where('stok', '>', 0) // Hanya produk yang ada stoknya
            ->with('toko')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk toko berhasil diambil',
            'data' => [
                'barangs' => $barangs,
                'total' => $barangs->count()
            ]
        ]);
    }

    /**
     * Search products
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|min:2',
        ]);

        $barangs = Barang::where('nama_barang', 'like', '%' . $request->keyword . '%')
            ->orWhere('deskripsi', 'like', '%' . $request->keyword . '%')
            ->where('stok', '>', 0)
            ->with(['toko.user'])
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Hasil pencarian produk',
            'data' => [
                'barangs' => $barangs,
                'total' => $barangs->count(),
                'keyword' => $request->keyword
            ]
        ]);
    }
}
