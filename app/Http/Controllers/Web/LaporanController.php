<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Toko;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Halaman Utama Filter Laporan
     * KODINGAN INI UNTUK MENAMPILKAN DAFTAR PILIHAN TOKO YANG MAU DI-DOWNLOAD LAPORANNYA
     */
    public function index()
    {
        $user = Auth::user();

        // 1. Admin Pusat bisa memilih untuk mengunduh laporan dari seluruh toko yang terdaftar
        if ($user->role === 'admin') {
            $tokos = Toko::with('user', 'komunitas')->get();
        } 
        // 2. Komunitas hanya bisa memilih toko yang berafiliasi dengan komunitasnya
        elseif ($user->role === 'komunitas') {
            $tokos = Toko::where('komunitas_id', $user->komunitas_id)->with('user')->get();
        } else {
            $tokos = Toko::where('user_id', $user->id)->get();
        }

        return view('dashboard.laporan.index', compact('tokos'));
    }

    /**
     * Halaman Cetak Laporan Keuangan LPJ & Cash Flow 30 Hari
     * KODINGAN INI UNTUK MENAMPILKAN PRINT-OUT LAPORAN CASH FLOW 30 HARI TERAKHIR
     */
    public function cetak(Request $request, $id)
    {
        $user = Auth::user();
        $toko = Toko::with('user', 'komunitas')->findOrFail($id);

        // Validasi hak akses cetak laporan
        if ($user->role === 'komunitas' && $toko->komunitas_id !== $user->komunitas_id) {
            abort(403, 'Anda tidak diizinkan mencetak laporan toko dari komunitas lain.');
        }

        // Tentukan batas waktu 30 hari berjalan terakhir
        $startDate = Carbon::now()->subDays(30)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // Ambil transaksi toko terkait dalam 30 hari terakhir
        // Laporan hanya menghitung transaksi yang sudah tervalidasi ('proses' atau 'selesai')
        $transaksis = Transaksi::where('toko_id', $toko->id)
        ->whereBetween('created_at', [$startDate, $endDate])
        ->with(['user', 'details.barang'])
        ->latest()
        ->get();

        // Hitung ringkasan arus kas (Cash Flow)
        $totalPendapatan = 0;
        $transaksiSelesaiCount = 0;
        $transaksiProsesCount = 0;
        $transaksiBatalCount = 0;
        $totalPcsTerjual = 0;

        foreach ($transaksis as $transaksi) {
            if (in_array($transaksi->status, ['proses', 'selesai'])) {
                $totalPendapatan += $transaksi->total_harga;
                // Hitung total barang terjual dari relasi detail transaksi
                foreach ($transaksi->details as $detail) {
                    $totalPcsTerjual += $detail->jumlah;
                }
                if ($transaksi->status === 'selesai') {
                    $transaksiSelesaiCount++;
                } else {
                    $transaksiProsesCount++;
                }
            } elseif ($transaksi->status === 'batal') {
                $transaksiBatalCount++;
            }
        }

        return view('dashboard.laporan.cetak', compact(
            'toko', 
            'transaksis', 
            'totalPendapatan', 
            'transaksiSelesaiCount', 
            'transaksiProsesCount', 
            'transaksiBatalCount',
            'totalPcsTerjual',
            'startDate', 
            'endDate'
        ));
    }
}
