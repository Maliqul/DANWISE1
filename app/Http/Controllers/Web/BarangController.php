<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    /**
     * Tampilan daftar produk/barang
     */
    public function index()
    {
        $user = Auth::user();

        // 1. Admin Pusat melihat semua produk
        if ($user->role === 'admin') {
            $barangs = Barang::with('toko')->latest()->paginate(10);
        }
        // 2. Komunitas hanya melihat daftar produk milik toko yang berafiliasi dengan komunitasnya
        elseif ($user->role === 'komunitas') {
            $tokoIds = Toko::where('komunitas_id', $user->komunitas_id)->pluck('id');
            $barangs = Barang::whereIn('toko_id', $tokoIds)->with('toko')->latest()->paginate(10);
        } else {
            $barangs = Barang::latest()->paginate(10);
        }

        return view('dashboard.barangs.index', compact('barangs'));
    }

    /**
     * Form tambah produk
     */
    public function create()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $tokos = Toko::all();
        } else {
            $tokos = Toko::where('komunitas_id', $user->komunitas_id)->get();
        }
        return view('dashboard.barangs.create', compact('tokos'));
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'toko_id' => 'required|exists:tokos,id',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $toko = Toko::findOrFail($request->toko_id);
        
        // Verifikasi kepemilikan toko jika role-nya komunitas
        if ($user->role !== 'admin' && $toko->komunitas_id !== $user->komunitas_id) {
            abort(403, 'Toko ini tidak berafiliasi dengan komunitas Anda');
        }

        $data = $request->only(['nama_barang', 'harga', 'toko_id', 'deskripsi', 'stok']);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('barangs', 'public');
            $data['gambar'] = $path;
        }

        Barang::create($data);

        return redirect()->route('dashboard.barangs.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Form edit produk
     */
    public function edit($id)
    {
        $user = Auth::user();
        $barang = Barang::findOrFail($id);

        if ($user->role !== 'admin') {
            if ($barang->toko->komunitas_id !== $user->komunitas_id) {
                abort(403, 'Produk ini tidak berafiliasi dengan komunitas Anda');
            }
            $tokos = Toko::where('komunitas_id', $user->komunitas_id)->get();
        } else {
            $tokos = Toko::all();
        }

        return view('dashboard.barangs.edit', compact('barang', 'tokos'));
    }

    /**
     * Update data produk
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $barang = Barang::findOrFail($id);

        if ($user->role !== 'admin' && $barang->toko->komunitas_id !== $user->komunitas_id) {
            abort(403);
        }

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'toko_id' => 'required|exists:tokos,id',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $toko = Toko::findOrFail($request->toko_id);
        if ($user->role !== 'admin' && $toko->komunitas_id !== $user->komunitas_id) {
            abort(403);
        }

        $data = $request->only(['nama_barang', 'harga', 'toko_id', 'deskripsi', 'stok']);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($barang->gambar && file_exists(storage_path('app/public/' . $barang->gambar))) {
                @unlink(storage_path('app/public/' . $barang->gambar));
            }
            $path = $request->file('gambar')->store('barangs', 'public');
            $data['gambar'] = $path;
        }

        $barang->update($data);

        return redirect()->route('dashboard.barangs.index')->with('success', 'Barang berhasil diupdate!');
    }

    /**
     * Hapus produk
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $barang = Barang::findOrFail($id);

        if ($user->role !== 'admin' && $barang->toko->komunitas_id !== $user->komunitas_id) {
            abort(403);
        }

        // Hapus file gambar produk
        if ($barang->gambar && file_exists(storage_path('app/public/' . $barang->gambar))) {
            @unlink(storage_path('app/public/' . $barang->gambar));
        }

        $barang->delete();

        return redirect()->route('dashboard.barangs.index')->with('success', 'Barang berhasil dihapus!');
    }
}
