<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Barang;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['user', 'barang'])->latest()->paginate(10);
        return view('dashboard.transaksis.index', compact('transaksis'));
    }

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
            'status' => 'required|in:pending,proses,selesai,batal',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $total_harga = $barang->harga * $request->jumlah;

        Transaksi::create([
            'user_id' => $request->user_id,
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $total_harga,
            'status' => $request->status,
        ]);

        return redirect()->route('dashboard.transaksis.index')->with('success', 'Transaksi berhasil dibuat!');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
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
            'status' => 'required|in:pending,proses,selesai,batal',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $total_harga = $barang->harga * $request->jumlah;

        $transaksi->update([
            'user_id' => $request->user_id,
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $total_harga,
            'status' => $request->status,
        ]);

        return redirect()->route('dashboard.transaksis.index')->with('success', 'Transaksi berhasil diupdate!');
    }

    public function destroy($id)
    {
        Transaksi::destroy($id);
        return redirect()->route('dashboard.transaksis.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}

