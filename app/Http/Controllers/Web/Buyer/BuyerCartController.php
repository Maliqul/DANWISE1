<?php

namespace App\Http\Controllers\Web\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Barang;

class BuyerCartController extends Controller
{
    public function index()
    {
        // TEMPORARY: Use first buyer user for testing if not authenticated
        $user = Auth::user();
        if (!$user) {
            $user = \App\Models\User::where('role', 'buyer')->where('status', 'approved')->first();
        }

        if (!$user) {
            $carts = collect();
            $total = 0;
        } else {
            $carts = Cart::where('user_id', $user->id)
                ->with('barang.toko')
                ->get();

            $total = $carts->sum(function ($cart) {
                return $cart->jumlah * $cart->barang->harga;
            });
        }

        return view('buyer.cart.index', compact('carts', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        // TEMPORARY: Use first buyer user for testing if not authenticated
        $user = Auth::user();
        if (!$user) {
            $user = \App\Models\User::where('role', 'buyer')->where('status', 'approved')->first();
        }

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan. Silakan login terlebih dahulu.');
        }

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok produk tidak mencukupi. Stok tersedia: ' . $barang->stok);
        }

        $cart = Cart::where('user_id', $user->id)
            ->where('barang_id', $request->barang_id)
            ->first();

        if ($cart) {
            $newJumlah = $cart->jumlah + $request->jumlah;
            if ($barang->stok < $newJumlah) {
                return back()->with('error', 'Stok produk tidak mencukupi');
            }
            $cart->update(['jumlah' => $newJumlah]);
        } else {
            Cart::create([
                'user_id' => $user->id,
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        // TEMPORARY: Use first buyer user for testing if not authenticated
        $user = Auth::user();
        if (!$user) {
            $user = \App\Models\User::where('role', 'buyer')->where('status', 'approved')->first();
        }

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        $cart = Cart::where('user_id', $user->id)->findOrFail($id);

        if ($cart->barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok produk tidak mencukupi. Stok tersedia: ' . $cart->barang->stok);
        }

        $cart->update(['jumlah' => $request->jumlah]);

        return back()->with('success', 'Keranjang berhasil diperbarui');
    }

    public function destroy($id)
    {
        // TEMPORARY: Use first buyer user for testing if not authenticated
        $user = Auth::user();
        if (!$user) {
            $user = \App\Models\User::where('role', 'buyer')->where('status', 'approved')->first();
        }

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        $cart = Cart::where('user_id', $user->id)->findOrFail($id);
        $cart->delete();

        return back()->with('success', 'Item berhasil dihapus dari keranjang');
    }

    public function clear()
    {
        // TEMPORARY: Use first buyer user for testing if not authenticated
        $user = Auth::user();
        if (!$user) {
            $user = \App\Models\User::where('role', 'buyer')->where('status', 'approved')->first();
        }

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        Cart::where('user_id', $user->id)->delete();

        return back()->with('success', 'Keranjang berhasil dikosongkan');
    }
}
