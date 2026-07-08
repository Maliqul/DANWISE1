<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Komunitas;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Daftar semua user (admin bisa lihat semua)
     */
    public function index()
    {
        $users = User::with('komunitas')->latest()->paginate(15);
        return view('dashboard.users.index', compact('users'));
    }

    public function create()
    {
        $komunitases = Komunitas::orderBy('nama_komunitas')->get();
        return view('dashboard.users.create', compact('komunitases'));
    }

    /**
     * Simpan user baru
     * Karena ADMIN yang membuat → status OTOMATIS 'approved'
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users',
            'password'      => 'required|min:8',
            'role'          => 'required|in:admin,buyer,seller,komunitas',
            'komunitas_id'  => 'nullable|exists:komunitas,id',
        ]);

        // Tentukan komunitas_id berdasarkan role
        $komunitasId = null;
        if ($request->role === 'seller' && $request->filled('komunitas_id')) {
            $komunitasId = $request->komunitas_id; // Seller Komunitas
        }
        // Untuk role 'komunitas', komunitas_id di-set terpisah (via KomunitasController)

        User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => bcrypt($request->password),
            'role'         => $request->role,
            'status'       => 'approved', // OTOMATIS APPROVED karena admin yang buat
            'komunitas_id' => $komunitasId,
        ]);

        return redirect()->route('dashboard.users.index')
            ->with('success', 'User berhasil dibuat! Status langsung Approved.');
    }

    public function edit($id)
    {
        $user = User::with('komunitas')->findOrFail($id);
        $komunitases = Komunitas::orderBy('nama_komunitas')->get();
        return view('dashboard.users.edit', compact('user', 'komunitases'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $id,
            'password'      => 'nullable|min:8',
            'role'          => 'required|in:admin,buyer,seller,komunitas',
            'status'        => 'required|in:pending,approved,rejected',
            'komunitas_id'  => 'nullable|exists:komunitas,id',
        ]);

        // Tentukan komunitas_id berdasarkan role
        $komunitasId = null;
        if ($request->role === 'seller' && $request->filled('komunitas_id')) {
            $komunitasId = $request->komunitas_id;
        } elseif ($request->role === 'komunitas') {
            $komunitasId = $user->komunitas_id; // Pertahankan yang sudah ada
        }

        $data = [
            'name'         => $request->name,
            'email'        => $request->email,
            'role'         => $request->role,
            'status'       => $request->status,
            'komunitas_id' => $komunitasId,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('dashboard.users.index')
            ->with('success', 'User berhasil diupdate!');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->route('dashboard.users.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
