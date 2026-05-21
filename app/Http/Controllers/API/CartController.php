<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Barang;

class CartController extends Controller
{
    /**
     * Get user's cart items
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $user = Auth::user();
        
        $carts = Cart::where('user_id', $user->id)
            ->with('barang.toko')
            ->get();

        $total = $carts->sum(function ($cart) {
            return $cart->jumlah * $cart->barang->harga;
        });

        return response()->json([
            'success' => true,
            'message' => 'Data keranjang berhasil diambil',
            'data' => [
                'carts' => $carts,
                'total_price' => $total,
                'total_items' => $carts->sum('jumlah')
            ]
        ]);
    }

    /**
     * Add product to cart
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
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

        // Check if item already in cart
        $cart = Cart::where('user_id', $user->id)
            ->where('barang_id', $request->barang_id)
            ->first();

        if ($cart) {
            // Update quantity
            $newJumlah = $cart->jumlah + $request->jumlah;
            
            if ($barang->stok < $newJumlah) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok produk tidak mencukupi untuk jumlah yang diminta'
                ], 400);
            }

            $cart->update(['jumlah' => $newJumlah]);
        } else {
            // Create new cart item
            $cart = Cart::create([
                'user_id' => $user->id,
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
            ]);
        }

        $cart->load('barang.toko');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'data' => [
                'cart' => $cart
            ]
        ], 201);
    }

    /**
     * Update cart item quantity
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)
            ->findOrFail($id);

        $barang = $cart->barang;

        // Check stock availability
        if ($barang->stok < $request->jumlah) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi. Stok tersedia: ' . $barang->stok
            ], 400);
        }

        $cart->update(['jumlah' => $request->jumlah]);
        $cart->load('barang.toko');

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil diperbarui',
            'data' => [
                'cart' => $cart
            ]
        ]);
    }

    /**
     * Remove item from cart
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)
            ->findOrFail($id);

        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus dari keranjang',
            'data' => []
        ]);
    }

    /**
     * Clear all cart items
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function clear()
    {
        $user = Auth::user();
        Cart::where('user_id', $user->id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil dikosongkan',
            'data' => []
        ]);
    }
}
