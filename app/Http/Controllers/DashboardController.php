<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Toko;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Komunitas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Sesuaikan key agar sama dengan yang dipanggil di Flutter
        $stats = [
            'user_count'      => User::count(),
            'toko_count'      => Toko::count(),
            'barang_count'    => Barang::count(),
            'transaksi_count' => Transaksi::count(),
            'komunitas_count' => Komunitas::count(),
        ];

        // Jika request berasal dari Flutter (API), kembalikan JSON
        return response()->json([
            'success' => true,
            'message' => 'Statistik DanWise berhasil dimuat',
            'data'    => $stats
        ], 200);
    }
}