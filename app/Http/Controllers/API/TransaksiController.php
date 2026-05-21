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
            Transaksi::with(['user', 'barang'])->get()
         );
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'total_harga' => 'required|numeric|min:0',
            'status' => 'nullable|in:pending,completed,cancelled'
        ]);

        $transaksi = Transaksi::create($request->all());
        return new TransaksiResource($transaksi);
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['user', 'barang'])->findOrFail($id);
        return new TransaksiResource($transaksi);
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'jumlah' => 'sometimes|integer|min:1',
            'total_harga' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:pending,completed,cancelled'
        ]);

        $transaksi->update($request->all());
        return new TransaksiResource($transaksi);
    }

    public function destroy($id)
    {
        Transaksi::destroy($id);
        return response()->json(['message' => 'Transaksi deleted']);
    }
}
