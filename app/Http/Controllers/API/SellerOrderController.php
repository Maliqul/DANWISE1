<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;

class SellerOrderController extends Controller
{
    private function myToko()
    {
        $toko = Auth::user()->toko;
        abort_unless($toko, 404, 'Toko belum terdaftar untuk akun ini');
        return $toko;
    }

    /**
     * Daftar pesanan masuk untuk toko milik seller yang sedang login.
     */
    public function index(Request $request)
    {
        $toko = $this->myToko();

        $query = Transaksi::where('toko_id', $toko->id)
            ->with(['user', 'details.barang']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pesanan berhasil diambil',
            'data' => $orders
        ]);
    }

    /**
     * Terima pesanan: pending/paid/menunggu_verifikasi -> proses.
     */
    public function accept($id)
    {
        return $this->updateStatus($id, 'proses');
    }

    /**
     * Tolak pesanan -> cancelled.
     */
    public function reject($id)
    {
        return $this->updateStatus($id, 'cancelled');
    }

    /**
     * Selesaikan pesanan: proses -> selesai.
     */
    public function complete($id)
    {
        return $this->updateStatus($id, 'selesai');
    }

    private function updateStatus($id, string $status)
    {
        $toko = $this->myToko();
        $transaksi = Transaksi::where('toko_id', $toko->id)->findOrFail($id);
        $transaksi->update(['status' => $status]);

        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diperbarui',
            'data' => $transaksi->fresh(['user', 'details.barang'])
        ]);
    }
}
