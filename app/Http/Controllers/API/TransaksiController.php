<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;    
use App\Models\Transaksi;
use App\Models\Barang;
use App\Http\Resources\BarangResource;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Resources\TransaksiResource;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        return TransaksiResource::collection(
            Transaksi::with(['user', 'toko', 'details.barang'])->get()
         );
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'nullable|in:pending,completed,cancelled,menunggu_verifikasi,proses,selesai,batal'
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $total_harga = $barang->harga * $request->jumlah;

        $transaksi = Transaksi::create([
            'user_id' => $request->user_id,
            'toko_id' => $barang->toko_id,
            'total_harga' => $total_harga,
            'status' => $request->status ?? 'pending',
            'bukti_pembayaran' => null
        ]);

        \App\Models\TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'barang_id' => $barang->id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $barang->harga
        ]);

        $transaksi->load(['user', 'toko', 'details.barang']);
        return new TransaksiResource($transaksi);
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['user', 'toko', 'details.barang'])->findOrFail($id);
        return new TransaksiResource($transaksi);
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'status' => 'sometimes|in:pending,completed,cancelled,menunggu_verifikasi,proses,selesai,batal'
        ]);

        $transaksi->update($request->all());
        
        $transaksi->load(['user', 'toko', 'details.barang']);
        return new TransaksiResource($transaksi);
    }

    public function destroy($id)
    {
        Transaksi::destroy($id);
        return response()->json(['message' => 'Transaksi deleted']);
    }
}
