<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            ->with(['barang.toko.user']);

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Sort by latest
        $transactions = $query->latest()->get();

        $totalPending = Transaksi::where('user_id', $user->id)
            ->where('status', 'pending')
            ->sum('total_harga');

        $totalCompleted = Transaksi::where('user_id', $user->id)
            ->where('status', 'completed')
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
            ->with(['barang.toko.user'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail transaksi berhasil diambil',
            'data' => [
                'transaction' => $transaksi
            ]
        ]);
    }
}
