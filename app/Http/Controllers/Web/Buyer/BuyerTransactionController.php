<?php

namespace App\Http\Controllers\Web\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transaksi;
use App\Models\Cart;
use App\Models\Barang;

class BuyerTransactionController extends Controller
{
    public function index(Request $request)
    {
        // TEMPORARY: Use first buyer user for testing if not authenticated
        $user = Auth::user();
        if (!$user) {
            $user = \App\Models\User::where('role', 'buyer')->where('status', 'approved')->first();
        }

        if (!$user) {
            $transactions = collect();
            $summary = [
                'total_pending' => 0,
                'total_completed' => 0,
                'total_transactions' => 0,
            ];
        } else {
            $query = Transaksi::where('user_id', $user->id)
                ->with(['toko.user', 'details.barang']);

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            $transactions = $query->latest()->paginate(10);

            $summary = [
                'total_pending' => Transaksi::where('user_id', $user->id)->where('status', 'pending')->sum('total_harga'),
                'total_completed' => Transaksi::where('user_id', $user->id)->where('status', 'completed')->sum('total_harga'),
                'total_transactions' => Transaksi::where('user_id', $user->id)->count(),
            ];
        }

        return view('buyer.transactions.index', compact('transactions', 'summary'));
    }

    public function show($id)
    {
        $user = Auth::user();
        
        $transaction = Transaksi::where('user_id', $user->id)
            ->with(['toko.user', 'details.barang'])
            ->findOrFail($id);

        return view('buyer.transactions.show', compact('transaction'));
    }

    public function checkout()
    {
        $user = Auth::user();
        
        $carts = Cart::where('user_id', $user->id)
            ->with('barang')
            ->get();

        if ($carts->isEmpty()) {
            return back()->with('error', 'Keranjang kosong');
        }

        // Validate stock
        foreach ($carts as $cart) {
            if ($cart->barang->stok < $cart->jumlah) {
                return back()->with('error', 'Stok produk "' . $cart->barang->nama_barang . '" tidak mencukupi');
            }
        }

        DB::beginTransaction();
        try {
            // KODINGAN INI UNTUK PENGELOMPOKAN CHECKOUT PER TOKO
            $groupedCarts = $carts->groupBy(function ($cart) {
                return $cart->barang->toko_id;
            });

            foreach ($groupedCarts as $tokoId => $cartItems) {
                $totalHargaToko = 0;
                foreach ($cartItems as $cart) {
                    $totalHargaToko += $cart->jumlah * $cart->barang->harga;
                }

                // KODINGAN INI MEMBUAT TRANSAKSI MASTER/INVOICE INDUK
                $transaksi = Transaksi::create([
                    'user_id' => $user->id,
                    'toko_id' => $tokoId,
                    'total_harga' => $totalHargaToko,
                    'status' => 'pending',
                    'bukti_pembayaran' => null
                ]);

                foreach ($cartItems as $cart) {
                    // KODINGAN INI UNTUK RINCIAN DARI INVOICE TERSEBUT
                    \App\Models\TransaksiDetail::create([
                        'transaksi_id' => $transaksi->id,
                        'barang_id' => $cart->barang_id,
                        'jumlah' => $cart->jumlah,
                        'harga_satuan' => $cart->barang->harga
                    ]);

                    $cart->barang->decrement('stok', $cart->jumlah);
                    $cart->delete();
                }
            }

            DB::commit();

            return redirect()->route('buyer.transactions.index')->with('success', 'Checkout berhasil! Transaksi telah dibuat');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat checkout: ' . $e->getMessage());
        }
    }
}
