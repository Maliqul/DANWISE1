<?php

namespace App\Http\Controllers\Web\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Toko;

class BuyerProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with(['toko.user'])
            ->where('stok', '>', 0);

        // Search
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by toko
        if ($request->has('toko_id')) {
            $query->where('toko_id', $request->toko_id);
        }

        $barangs = $query->latest()->paginate(12);
        $tokos = Toko::where('status_verifikasi', true)->get();

        return view('buyer.products.index', compact('barangs', 'tokos'));
    }

    public function show($id)
    {
        $barang = Barang::with(['toko.user'])
            ->findOrFail($id);

        // Get related products from same store
        $related_products = Barang::where('toko_id', $barang->toko_id)
            ->where('id', '!=', $barang->id)
            ->where('stok', '>', 0)
            ->take(4)
            ->get();

        return view('buyer.products.show', compact('barang', 'related_products'));
    }
}
