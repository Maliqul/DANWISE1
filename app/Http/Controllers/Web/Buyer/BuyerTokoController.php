<?php

namespace App\Http\Controllers\Web\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Toko;
use Illuminate\Support\Facades\DB;

class BuyerTokoController extends Controller
{
    public function index(Request $request)
    {
        $query = Toko::where('status_verifikasi', true)
            ->with(['user', 'barangs']);

        // Search by name
        if ($request->has('search')) {
            $query->where('nama_toko', 'like', '%' . $request->search . '%');
        }

        // Filter by location if provided
        if ($request->has('latitude') && $request->has('longitude')) {
            $latitude = $request->latitude;
            $longitude = $request->longitude;
            $radius = $request->radius ?? 5;

            $query->select('tokos.*')
                ->selectRaw(
                    '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                    [$latitude, $longitude, $latitude]
                )
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->having('distance', '<=', $radius)
                ->orderBy('distance');
        } else {
            $query->latest();
        }

        $tokos = $query->paginate(12);

        return view('buyer.tokos.index', compact('tokos'));
    }

    public function show($id)
    {
        $toko = Toko::where('status_verifikasi', true)
            ->with(['user', 'barangs'])
            ->findOrFail($id);

        $barangs = $toko->barangs()->where('stok', '>', 0)->paginate(12);

        return view('buyer.tokos.show', compact('toko', 'barangs'));
    }
}
