<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use App\Models\Transaksi;

class SellerDashboardController extends Controller
{
    /**
     * Statistik dashboard seller: total/pending/selesai order,
     * pemasukan hari ini, total produk.
     */
    public function index()
    {
        $toko = Auth::user()->toko;

        if (!$toko) {
            return response()->json([
                'success' => false,
                'message' => 'Toko belum terdaftar untuk akun ini'
            ], 404);
        }

        $totalOrders = Transaksi::where('toko_id', $toko->id)->count();
        $pendingOrders = Transaksi::where('toko_id', $toko->id)
            ->whereIn('status', ['pending', 'menunggu_verifikasi', 'paid'])
            ->count();
        $completedOrders = Transaksi::where('toko_id', $toko->id)
            ->where('status', 'selesai')
            ->count();
        $todayIncome = Transaksi::where('toko_id', $toko->id)
            ->where('status', 'selesai')
            ->whereDate('created_at', now()->toDateString())
            ->sum('total_harga');
        $totalProducts = Barang::where('toko_id', $toko->id)->count();

        return response()->json([
            'success' => true,
            'message' => 'Statistik dashboard berhasil diambil',
            'data' => [
                'totalOrders' => $totalOrders,
                'pendingOrders' => $pendingOrders,
                'completedOrders' => $completedOrders,
                'todayIncome' => (float) $todayIncome,
                'totalProducts' => $totalProducts,
                'averageRating' => 4.7,
            ]
        ]);
    }
}
