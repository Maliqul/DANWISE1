<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Transaksi;
use App\Models\Barang;

class CheckoutController extends Controller
{
    /**
     * Process checkout and create transactions
     * 
     * Membuat transaksi dari item di keranjang.
     * Setiap item di keranjang akan menjadi transaksi terpisah.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Get all cart items
        $carts = Cart::where('user_id', $user->id)
            ->with('barang')
            ->get();

        if ($carts->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang kosong'
            ], 400);
        }

        // Validate stock availability
        foreach ($carts as $cart) {
            if ($cart->barang->stok < $cart->jumlah) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok produk "' . $cart->barang->nama_barang . '" tidak mencukupi. Stok tersedia: ' . $cart->barang->stok
                ], 400);
            }
        }

        DB::beginTransaction();
        try {
            $transactions = [];
            $totalAll = 0;

            foreach ($carts as $cart) {
                // Calculate total price
                $totalHarga = $cart->jumlah * $cart->barang->harga;
                $totalAll += $totalHarga;

                // Create transaction
                $transaksi = Transaksi::create([
                    'user_id' => $user->id,
                    'barang_id' => $cart->barang_id,
                    'jumlah' => $cart->jumlah,
                    'total_harga' => $totalHarga,
                    'status' => 'pending', // Status awal pending, bisa diupdate oleh admin
                ]);

                // Reduce stock
                $cart->barang->decrement('stok', $cart->jumlah);

                // Delete cart item
                $cart->delete();

                $transaksi->load('barang.toko');
                $transactions[] = $transaksi;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Checkout berhasil. Transaksi telah dibuat',
                'data' => [
                    'transactions' => $transactions,
                    'total_all' => $totalAll,
                    'total_items' => count($transactions)
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat proses checkout: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Checkout single item (direct purchase)
     * 
     * Membeli produk langsung tanpa menambahkan ke keranjang terlebih dahulu.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function directPurchase(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $barang = Barang::findOrFail($request->barang_id);

        // Check stock availability
        if ($barang->stok < $request->jumlah) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi. Stok tersedia: ' . $barang->stok
            ], 400);
        }

        DB::beginTransaction();
        try {
            $totalHarga = $request->jumlah * $barang->harga;

            // Create transaction
            $transaksi = Transaksi::create([
                'user_id' => $user->id,
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
                'total_harga' => $totalHarga,
                'status' => 'pending',
            ]);

            // Reduce stock
            $barang->decrement('stok', $request->jumlah);

            DB::commit();

            $transaksi->load('barang.toko');

            return response()->json([
                'success' => true,
                'message' => 'Pembelian berhasil. Transaksi telah dibuat',
                'data' => [
                    'transaction' => $transaksi
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat proses pembelian: ' . $e->getMessage()
            ], 500);
        }
    }
}
