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
        $stats = [
            'users'      => User::count(),
            'tokos'      => Toko::count(),
            'barangs'    => Barang::count(),
            'transaksis' => Transaksi::count(),
            'komunitas'  => Komunitas::count(),
        ];

        $recent_transaksis = Transaksi::with(['user', 'barang'])->latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'recent_transaksis'));
    }
}