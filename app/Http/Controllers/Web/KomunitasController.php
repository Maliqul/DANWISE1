<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Komunitas;
use Illuminate\Http\Request;

class KomunitasController extends Controller
{
    public function index()
    {
        $komunitas = Komunitas::latest()->paginate(10);
        return view('dashboard.komunitas.index', compact('komunitas'));
    }

    public function create()
    {
        return view('dashboard.komunitas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_komunitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        Komunitas::create($request->all());

        return redirect()->route('dashboard.komunitas.index')->with('success', 'Komunitas berhasil dibuat!');
    }

    public function edit($id)
    {
        $komunitas = Komunitas::findOrFail($id);
        return view('dashboard.komunitas.edit', compact('komunitas'));
    }

    public function update(Request $request, $id)
    {
        $komunitas = Komunitas::findOrFail($id);
        
        $request->validate([
            'nama_komunitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $komunitas->update($request->all());

        return redirect()->route('dashboard.komunitas.index')->with('success', 'Komunitas berhasil diupdate!');
    }

    public function destroy($id)
    {
        Komunitas::destroy($id);
        return redirect()->route('dashboard.komunitas.index')->with('success', 'Komunitas berhasil dihapus!');
    }
}

