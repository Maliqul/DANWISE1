<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Transaksi;

class BuyerTransactionController extends Controller
{
    /**
     * Get all transactions for authenticated buyer
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Transaksi::where('user_id', $user->id)
            ->with(['toko.user', 'details.barang']);

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Sort by latest
        $transactions = $query->latest()->get();

        $totalPending = Transaksi::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'menunggu_verifikasi', 'paid'])
            ->sum('total_harga');

        $totalCompleted = Transaksi::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->sum('total_harga');

        return response()->json([
            'success' => true,
            'message' => 'Daftar transaksi berhasil diambil',
            'data' => [
                'transactions' => $transactions,
                'summary' => [
                    'total_pending' => $totalPending,
                    'total_completed' => $totalCompleted,
                    'total_transactions' => $transactions->count()
                ]
            ]
        ]);
    }

    /**
     * Get transaction detail by ID
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $transaksi = Transaksi::where('user_id', $user->id)
            ->with(['toko.user', 'details.barang'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail transaksi berhasil diambil',
            'data' => [
                'transaction' => $transaksi
            ]
        ]);
    }

    /**
     * Info pembayaran QRIS untuk sebuah transaksi: nomor order, gambar
     * QRIS toko tujuan, dan status terkini. Dipakai oleh QrisPaymentScreen
     * di mobile app (polling tiap beberapa detik).
     */
    public function payment($id)
    {
        $user = Auth::user();

        $transaksi = Transaksi::where('user_id', $user->id)
            ->with('toko')
            ->findOrFail($id);

        $qrisImage = $transaksi->toko->qris_image
            ? Storage::disk('public')->url($transaksi->toko->qris_image)
            : null;

        return response()->json([
            'success' => true,
            'message' => 'Info pembayaran berhasil diambil',
            'data' => [
                'order_number' => 'TRX-' . $transaksi->id,
                'amount' => (float) $transaksi->total_harga,
                'seller_qris' => $qrisImage,
                'status' => $transaksi->status,
            ]
        ]);
    }

    /**
     * Buyer menandai bahwa pembayaran QRIS sudah dilakukan (tap konfirmasi
     * di app, tanpa upload bukti). Status: pending -> paid.
     */
    public function confirmPayment($id)
    {
        $user = Auth::user();

        $transaksi = Transaksi::where('user_id', $user->id)->findOrFail($id);
        $transaksi->update(['status' => 'paid']);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi',
            'data' => [
                'transaction' => $transaksi->fresh()
            ]
        ]);
    }

    /**
     * Upload bukti pembayaran QR (untuk Flutter / mobile basis)
     * KODINGAN INI UNTUK FITUR UNGGAH BUKTI BAYAR QR DARI HP PEMBELI
     */
    public function uploadBuktiPembayaran(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $user = Auth::user();
        $transaksi = Transaksi::where('user_id', $user->id)->findOrFail($id);

        if ($request->hasFile('bukti_pembayaran')) {
            // Hapus bukti bayar lama jika ada
            if ($transaksi->bukti_pembayaran && file_exists(storage_path('app/public/' . $transaksi->bukti_pembayaran))) {
                @unlink(storage_path('app/public/' . $transaksi->bukti_pembayaran));
            }

            // Simpan file ke storage
            $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

            // Update transaksi: simpan path file & ubah status ke 'menunggu_verifikasi'
            $transaksi->update([
                'bukti_pembayaran' => $path,
                'status' => 'menunggu_verifikasi'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bukti pembayaran QR berhasil diunggah, menunggu verifikasi keuangan',
                'data' => [
                    'transaction' => $transaksi
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'File bukti pembayaran tidak ditemukan'
        ], 400);
    }
}
