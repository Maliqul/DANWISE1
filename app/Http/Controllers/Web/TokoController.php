<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index()
    {
        $tokos = Toko::with('user')->latest()->paginate(10);
        return view('dashboard.tokos.index', compact('tokos'));
    }

    public function create()
    {
        $users = User::all();
        return view('dashboard.tokos.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'alamat' => 'required|string|max:255',
        ]);

        Toko::create($request->all());

        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil dibuat!');
    }

    public function edit($id)
    {
        $toko = Toko::findOrFail($id);
        $users = User::all();
        return view('dashboard.tokos.edit', compact('toko', 'users'));
    }

    public function update(Request $request, $id)
    {
        $toko = Toko::findOrFail($id);
        
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'alamat' => 'required|string|max:255',
            'status_verifikasi' => 'boolean'
        ]);

        $toko->update($request->all());

        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil diupdate!');
    }

    public function destroy($id)
    {
        Toko::destroy($id);
        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil dihapus!');
    }

    public function verifikasi(Request $request, $id)
    {
        $toko = Toko::findOrFail($id);
        $toko->update(['status_verifikasi' => 1]);
        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil diverifikasi!');
    }
}

