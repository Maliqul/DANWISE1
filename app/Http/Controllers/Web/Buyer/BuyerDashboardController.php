<?php

namespace App\Http\Controllers\Web\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Transaksi;
use App\Models\Toko;
use App\Models\Barang;

class BuyerDashboardController extends Controller
{
    public function index()
    {
        // TEMPORARY: Use first buyer user for testing if not authenticated
        $user = Auth::user();
        if (!$user) {
            $user = \App\Models\User::where('role', 'buyer')->where('status', 'approved')->first();
        }

        if (!$user) {
            $stats = [
                'cart_items' => 0,
                'total_transactions' => 0,
                'pending_transactions' => 0,
                'completed_transactions' => 0,
                'total_tokos' => Toko::where('status_verifikasi', true)->count(),
                'total_products' => Barang::where('stok', '>', 0)->count(),
            ];
            $recent_transactions = collect();
            $cart_items = collect();
        } else {
            $stats = [
                'cart_items' => Cart::where('user_id', $user->id)->sum('jumlah'),
                'total_transactions' => Transaksi::where('user_id', $user->id)->count(),
                'pending_transactions' => Transaksi::where('user_id', $user->id)->where('status', 'pending')->count(),
                'completed_transactions' => Transaksi::where('user_id', $user->id)->where('status', 'completed')->count(),
                'total_tokos' => Toko::where('status_verifikasi', true)->count(),
                'total_products' => Barang::where('stok', '>', 0)->count(),
            ];

            $recent_transactions = Transaksi::where('user_id', $user->id)
                ->with(['toko', 'details.barang'])
                ->latest()
                ->take(5)
                ->get();

            $cart_items = Cart::where('user_id', $user->id)
                ->with('barang.toko')
                ->latest()
                ->take(3)
                ->get();
        }

        return view('buyer.dashboard.index', compact('stats', 'recent_transactions', 'cart_items'));
    }
}
