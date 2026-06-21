<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Toko;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('toko')->latest()->paginate(10);
        return view('dashboard.barangs.index', compact('barangs'));
    }

    public function create()
    {
        $tokos = Toko::all();
        return view('dashboard.barangs.create', compact('tokos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'toko_id' => 'required|exists:tokos,id',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only(['nama_barang', 'harga', 'toko_id', 'deskripsi', 'stok']);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('barangs', 'public');
            $data['gambar'] = $path;
        }

        Barang::create($data);

        return redirect()->route('dashboard.barangs.index')->with('success', 'Barang berhasil dibuat!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $tokos = Toko::all();
        return view('dashboard.barangs.edit', compact('barang', 'tokos'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'toko_id' => 'required|exists:tokos,id',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only(['nama_barang', 'harga', 'toko_id', 'deskripsi', 'stok']);

        if ($request->hasFile('gambar')) {
            // Delete old file if exists
            if ($barang->gambar && file_exists(storage_path('app/public/' . $barang->gambar))) {
                @unlink(storage_path('app/public/' . $barang->gambar));
            }
            $path = $request->file('gambar')->store('barangs', 'public');
            $data['gambar'] = $path;
        }

        $barang->update($data);

        return redirect()->route('dashboard.barangs.index')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        if ($barang->gambar && file_exists(storage_path('app/public/' . $barang->gambar))) {
            @unlink(storage_path('app/public/' . $barang->gambar));
        }
        $barang->delete();
        
        return redirect()->route('dashboard.barangs.index')->with('success', 'Barang berhasil dihapus!');
    }
}

