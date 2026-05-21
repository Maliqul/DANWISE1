<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Komunitas;
use Illuminate\Http\Request;

class KomunitasController extends Controller
{
    public function index()
    {
        $komunitas = Komunitas::all();
        return response()->json($komunitas);
    }

    public function show($id)
    {
        $komunitas = Komunitas::findOrFail($id);
        return response()->json($komunitas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_komunitas' => 'required|string|max:255',
            'deskripsi' => 'nullable|string'
        ]);

        return Komunitas::create($request->all());
    }

    public function update(Request $request, $id)
    {
        $komunitas = Komunitas::findOrFail($id);

        $request->validate([
            'nama_komunitas' => 'sometimes|string|max:255',
            'deskripsi' => 'sometimes|string'
        ]);

        $komunitas->update($request->all());
        return response()->json($komunitas);
    }

    public function destroy($id)
    {
        Komunitas::destroy($id);
        return response()->json(['message' => 'Komunitas deleted']);
    }
}
