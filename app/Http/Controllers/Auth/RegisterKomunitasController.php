<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Komunitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterKomunitasController extends Controller
{
    /**
     * Tampilan form pendaftaran komunitas
     * KODINGAN INI UNTUK REGISTER SATU PINTU PENGURUS KOMUNITAS
     */
    public function showRegistrationForm()
    {
        return view('auth.register_komunitas');
    }

    /**
     * Proses pendaftaran komunitas baru
     */
    public function register(Request $request)
    {
        $request->validate([
            'nama_komunitas' => 'required|string|max:255',
            'ketua' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'sk_organisasi' => 'required|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        // Upload berkas SK Organisasi
        $skPath = null;
        if ($request->hasFile('sk_organisasi')) {
            $skPath = $request->file('sk_organisasi')->store('sk_organisasi', 'public');
        }

        // KODINGAN INI UNTUK MEMBUAT ENTITAS KOMUNITAS BARU
        $komunitas = Komunitas::create([
            'nama_komunitas' => $request->nama_komunitas,
            'ketua' => $request->ketua,
            'deskripsi' => $request->deskripsi ?? 'Pendaftaran Komunitas Baru Melalui Portal',
            'sk_organisasi' => $skPath
        ]);

        // KODINGAN INI UNTUK MEMBUAT USER PENDAFTAR DENGAN STATUS PENDING
        User::create([
            'name' => $request->ketua,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'komunitas',
            'status' => 'pending', // Belum bisa login sebelum disetujui Admin Pusat
            'komunitas_id' => $komunitas->id
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Mohon tunggu persetujuan SK Organisasi oleh Admin Pusat sebelum Anda dapat login.');
    }
}
