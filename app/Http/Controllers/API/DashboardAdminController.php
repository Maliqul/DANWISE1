<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Toko;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Komunitas;

class DashboardAdminController extends Controller
{
    public function index()
    {
        return response()->json([
            'users' => User::count(),
            'tokos' => Toko::count(),
            'barangs' => Barang::count(),
            'transaksis' => Transaksi::count(),
            'komunitas' => Komunitas::count(),
            'recent_transaksis' => Transaksi::with(['user', 'toko', 'details.barang'])->latest()->take(5)->get(),
        ]);
    }
}
