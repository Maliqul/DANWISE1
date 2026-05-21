<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Transaksi;

class BuyerDashboardController extends Controller
{
    /**
     * Get buyer dashboard data
     * 
     * Menampilkan ringkasan data untuk buyer:
     * - Total item di keranjang
     * - Total transaksi
     * - Transaksi pending
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $user = Auth::user();

        $cartCount = Cart::where('user_id', $user->id)->sum('jumlah');
        $totalTransactions = Transaksi::where('user_id', $user->id)->count();
        $pendingTransactions = Transaksi::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Data dashboard berhasil diambil',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'status' => $user->status,
                ],
                'statistics' => [
                    'cart_items' => $cartCount,
                    'total_transactions' => $totalTransactions,
                    'pending_transactions' => $pendingTransactions,
                ]
            ]
        ]);
    }
}
