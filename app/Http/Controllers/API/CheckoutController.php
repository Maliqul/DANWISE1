<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Barang;

class CheckoutController extends Controller
{
    /**
     * Process checkout and create transactions
     * 
     * KODINGAN INI UNTUK PROSES CHECKOUT KERANJANG BELANJA
     * Mengelompokkan item berdasarkan Toko, membuat satu invoice (Transaksi) per Toko,
     * dan memasukkan item ke detail transaksi (TransaksiDetail).
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Ambil semua item di keranjang beserta data barang
        $carts = Cart::where('user_id', $user->id)
            ->with('barang')
            ->get();

        if ($carts->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang kosong'
            ], 400);
        }

        // Validasi ketersediaan stok untuk semua barang di keranjang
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

            // Kelompokkan item belanja berdasarkan toko_id
            $groupedCarts = $carts->groupBy(function ($cart) {
                return $cart->barang->toko_id;
            });

            foreach ($groupedCarts as $tokoId => $cartItems) {
                $totalHargaToko = 0;
                foreach ($cartItems as $cart) {
                    $totalHargaToko += $cart->jumlah * $cart->barang->harga;
                }
                $totalAll += $totalHargaToko;

                // KODINGAN INI UNTUK MEMBUAT NOTA/INVOICE INDUK PER TOKO
                $transaksi = Transaksi::create([
                    'user_id' => $user->id,
                    'toko_id' => $tokoId,
                    'total_harga' => $totalHargaToko,
                    'status' => 'pending',
                    'bukti_pembayaran' => null
                ]);

                // Simpan rincian barang ke tabel anak (transaksi_details)
                foreach ($cartItems as $cart) {
                    TransaksiDetail::create([
                        'transaksi_id' => $transaksi->id,
                        'barang_id' => $cart->barang_id,
                        'jumlah' => $cart->jumlah,
                        'harga_satuan' => $cart->barang->harga,
                    ]);

                    // Kurangi stok barang
                    $cart->barang->decrement('stok', $cart->jumlah);

                    // Hapus dari keranjang belanja
                    $cart->delete();
                }

                // Muat relasi toko dan detail barang untuk respon API
                $transaksi->load(['toko', 'details.barang']);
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
     * KODINGAN INI UNTUK PEMBELIAN LANGSUNG TANPA MASUK KERANJANG
     * Membuat satu invoice induk dan satu baris detail barang.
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

        // Cek ketersediaan stok
        if ($barang->stok < $request->jumlah) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi. Stok tersedia: ' . $barang->stok
            ], 400);
        }

        DB::beginTransaction();
        try {
            $totalHarga = $request->jumlah * $barang->harga;

            // KODINGAN INI UNTUK MEMBUAT NOTA INDUK
            $transaksi = Transaksi::create([
                'user_id' => $user->id,
                'toko_id' => $barang->toko_id,
                'total_harga' => $totalHarga,
                'status' => 'pending',
                'bukti_pembayaran' => null
            ]);

            // KODINGAN INI UNTUK RINCIAN DETAIL BARANG DI NOTA TERSEBUT
            TransaksiDetail::create([
                'transaksi_id' => $transaksi->id,
                'barang_id' => $barang->id,
                'jumlah' => $request->jumlah,
                'harga_satuan' => $barang->harga,
            ]);

            // Kurangi stok barang
            $barang->decrement('stok', $request->jumlah);

            DB::commit();

            $transaksi->load(['toko', 'details.barang']);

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
