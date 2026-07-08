<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    /**
     * Tampilan daftar transaksi
     * KODINGAN INI UNTUK MENAMPILKAN TRANSAKSI YANG PERLU DIVALIDASI SECARA REAL-TIME
     */
    public function index()
    {
        $user = Auth::user();

        // 1. Admin Pusat mengawasi seluruh transaksi secara makro
        if ($user->role === 'admin') {
            $transaksis = Transaksi::with(['user', 'toko.komunitas', 'details.barang'])->latest()->paginate(10);
        }
        // 2. Komunitas hanya melihat transaksi dari toko yang berafiliasi dengan komunitas mereka
        elseif ($user->role === 'komunitas') {
            $transaksis = Transaksi::whereHas('toko', function ($query) use ($user) {
                $query->where('komunitas_id', $user->komunitas_id);
            })->with(['user', 'toko', 'details.barang'])->latest()->paginate(10);
        } else {
            $transaksis = Transaksi::where('user_id', $user->id)->with(['toko', 'details.barang'])->latest()->paginate(10);
        }

        return view('dashboard.transaksis.index', compact('transaksis'));
    }

    /**
     * KODINGAN INI UNTUK MEMBUAT TRANSAKSI SECARA MANUAL JIKA DIPERLUKAN
     */
    public function create()
    {
        $users = User::all();
        $barangs = Barang::all();
        return view('dashboard.transaksis.create', compact('users', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required|in:pending,menunggu_verifikasi,proses,selesai,batal',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $total_harga = $barang->harga * $request->jumlah;

        // Buat invoice master
        $transaksi = Transaksi::create([
            'user_id' => $request->user_id,
            'toko_id' => $barang->toko_id,
            'total_harga' => $total_harga,
            'status' => $request->status,
            'bukti_pembayaran' => null
        ]);

        // Buat baris detail transaksi
        \App\Models\TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'barang_id' => $barang->id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $barang->harga
        ]);

        return redirect()->route('dashboard.transaksis.index')->with('success', 'Transaksi berhasil dibuat!');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::with('details')->findOrFail($id);
        $users = User::all();
        $barangs = Barang::all();
        return view('dashboard.transaksis.edit', compact('transaksi', 'users', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required|in:pending,menunggu_verifikasi,proses,selesai,batal',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $total_harga = $barang->harga * $request->jumlah;

        // Update invoice master
        $transaksi->update([
            'user_id' => $request->user_id,
            'toko_id' => $barang->toko_id,
            'total_harga' => $total_harga,
            'status' => $request->status,
        ]);

        // Hapus detail lama dan masukkan detail baru
        $transaksi->details()->delete();

        \App\Models\TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'barang_id' => $barang->id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $barang->harga
        ]);

        return redirect()->route('dashboard.transaksis.index')->with('success', 'Transaksi berhasil diupdate!');
    }

    public function destroy($id)
    {
        Transaksi::destroy($id);
        return redirect()->route('dashboard.transaksis.index')->with('success', 'Transaksi berhasil dihapus!');
    }

    /**
     * Validasi Bukti Pembayaran QR (Validasi Keuangan Berjenjang)
     * KODINGAN INI UNTUK MEMVALIDASI BUKTI BAYAR MAHASISWA AGAR ARUS KAS TRANSPARAN 100%
     */
    public function validasi(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:setujui,tolak'
        ]);

        $user = Auth::user();
        $transaksi = Transaksi::with('toko')->findOrFail($id);
        $toko = $transaksi->toko;

        // 1. Validasi oleh Komunitas (Untuk toko yang berafiliasi dengan komunitasnya)
        if ($user->role === 'komunitas') {
            if ($toko->komunitas_id !== $user->komunitas_id) {
                return redirect()->route('dashboard.transaksis.index')->with('error', 'Anda tidak diizinkan memvalidasi transaksi komunitas lain.');
            }
        } 
        // 2. Validasi oleh Admin Pusat (Khusus untuk Penjual Independen / komunitas_id bernilai null)
        elseif ($user->role === 'admin') {
            if ($toko->komunitas_id !== null) {
                return redirect()->route('dashboard.transaksis.index')->with('error', 'Transaksi ini harus divalidasi oleh Admin Komunitas bersangkutan.');
            }
        } else {
            abort(403);
        }

        // Terapkan aksi persetujuan
        if ($request->action === 'setujui') {
            $transaksi->update(['status' => 'proses']); // Pembayaran valid, status berlanjut ke pengiriman/proses penjual
            $message = 'Bukti pembayaran berhasil disetujui!';
        } else {
            $transaksi->update(['status' => 'batal']); // Bukti pembayaran palsu/tidak valid, transaksi dibatalkan
            $message = 'Bukti pembayaran ditolak. Transaksi dibatalkan.';
        }

        return redirect()->route('dashboard.transaksis.index')->with('success', $message);
    }
}
