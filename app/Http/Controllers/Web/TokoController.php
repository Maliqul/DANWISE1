<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Toko;
use App\Models\User;
use App\Models\Komunitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TokoController extends Controller
{
    /**
     * Tampilan daftar toko
     */
    public function index()
    {
        $user = Auth::user();

        // 1. Admin Pusat melihat semua toko
        if ($user->role === 'admin') {
            $tokos = Toko::with(['user', 'komunitas'])->latest()->paginate(10);
        } 
        // 2. Komunitas hanya melihat daftar toko yang berafiliasi dengan komunitasnya
        elseif ($user->role === 'komunitas') {
            $tokos = Toko::where('komunitas_id', $user->komunitas_id)->with('user')->latest()->paginate(10);
        } else {
            $tokos = Toko::where('user_id', $user->id)->latest()->paginate(10);
        }

        return view('dashboard.tokos.index', compact('tokos'));
    }

    /**
     * Form tambah toko
     */
    public function create()
    {
        $user = Auth::user();
        $users = User::where('role', 'seller')->get();
        $komunitases = Komunitas::all();
        
        return view('dashboard.tokos.create', compact('users', 'komunitases'));
    }

    /**
     * Simpan toko baru
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'alamat' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'komunitas_id' => 'nullable|exists:komunitas,id',
        ]);

        $komunitas_id = $user->role === 'admin' ? $request->komunitas_id : $user->komunitas_id;

        Toko::create([
            'nama_toko' => $request->nama_toko,
            'user_id' => $request->user_id,
            'alamat' => $request->alamat,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status_verifikasi' => 1, // Otomatis aktif/diverifikasi
            'komunitas_id' => $komunitas_id
        ]);

        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil dibuat!');
    }

    /**
     * Form edit toko
     */
    public function edit($id)
    {
        $user = Auth::user();
        $toko = Toko::findOrFail($id);

        if ($user->role !== 'admin' && $toko->komunitas_id !== $user->komunitas_id) {
            abort(403, 'Anda tidak diizinkan mengubah toko dari komunitas lain');
        }

        $users = User::where('role', 'seller')->get();
        $komunitases = Komunitas::all();

        return view('dashboard.tokos.edit', compact('toko', 'users', 'komunitases'));
    }

    /**
     * Update data toko
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $toko = Toko::findOrFail($id);

        if ($user->role !== 'admin' && $toko->komunitas_id !== $user->komunitas_id) {
            abort(403);
        }

        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'alamat' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'komunitas_id' => 'nullable|exists:komunitas,id',
        ]);

        $komunitas_id = $user->role === 'admin' ? $request->komunitas_id : $toko->komunitas_id;

        $toko->update([
            'nama_toko' => $request->nama_toko,
            'user_id' => $request->user_id,
            'alamat' => $request->alamat,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'komunitas_id' => $komunitas_id,
        ]);

        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil diupdate!');
    }

    /**
     * Hapus toko
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $toko = Toko::findOrFail($id);

        if ($user->role !== 'admin' && $toko->komunitas_id !== $user->komunitas_id) {
            abort(403);
        }

        $toko->delete();

        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil dihapus!');
    }

    /**
     * Verifikasi Toko
     */
    public function verifikasi(Request $request, $id)
    {
        $user = Auth::user();
        $toko = Toko::findOrFail($id);
        
        if ($user->role !== 'admin' && $toko->komunitas_id !== $user->komunitas_id) {
            abort(403);
        }

        $toko->update(['status_verifikasi' => 1]);
        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil diverifikasi!');
    }
}
