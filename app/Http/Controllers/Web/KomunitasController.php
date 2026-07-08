<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Komunitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KomunitasController extends Controller
{
    /**
     * Daftar semua komunitas + list pending approval
     */
    public function index()
    {
        $komunitas = Komunitas::latest()->paginate(10);

        // Ambil komunitas yang masih pending approval
        $pendingCommunities = User::where('role', 'komunitas')
            ->where('status', 'pending')
            ->with('komunitas')
            ->latest()
            ->get();

        return view('dashboard.komunitas.index', compact('komunitas', 'pendingCommunities'));
    }

    /**
     * Form tambah komunitas baru (DIISI OLEH ADMIN)
     * Admin bisa menambahkan komunitas langsung beserta akun loginnya
     */
    public function create()
    {
        return view('dashboard.komunitas.create');
    }

    /**
     * Simpan komunitas baru + buat akun login komunitas (OTOMATIS APPROVED)
     * Karena admin yang membuat, status langsung 'approved'
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_komunitas' => 'required|string|max:255',
            'ketua'          => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'sk_organisasi'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|min:8',
        ]);

        // Upload SK Organisasi jika ada
        $skPath = null;
        if ($request->hasFile('sk_organisasi')) {
            $skPath = $request->file('sk_organisasi')->store('sk_organisasi', 'public');
        }

        // Buat record Komunitas
        $komunitas = Komunitas::create([
            'nama_komunitas' => $request->nama_komunitas,
            'ketua'          => $request->ketua,
            'deskripsi'      => $request->deskripsi ?? 'Komunitas baru dari portal DanWise',
            'sk_organisasi'  => $skPath,
        ]);

        // Buat User/akun login untuk komunitas ini
        // STATUS = 'approved' karena ADMIN yang membuat (otomatis disetujui)
        User::create([
            'name'         => $request->ketua,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role'         => 'komunitas',
            'status'       => 'approved', // OTOMATIS APPROVED karena admin yang buat
            'komunitas_id' => $komunitas->id,
        ]);

        return redirect()->route('dashboard.komunitas.index')
            ->with('success', 'Komunitas "' . $komunitas->nama_komunitas . '" berhasil ditambahkan! Akun komunitas langsung aktif dan bisa login.');
    }

    public function show($id)
    {
        return redirect()->route('dashboard.komunitas.edit', $id);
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
            'ketua'          => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
        ]);

        $komunitas->update($request->only('nama_komunitas', 'ketua', 'deskripsi'));

        return redirect()->route('dashboard.komunitas.index')->with('success', 'Komunitas berhasil diupdate!');
    }

    /**
     * Hapus komunitas beserta user yang terkait (wewenang Admin Pusat)
     */
    public function destroy($id)
    {
        $komunitas = Komunitas::findOrFail($id);

        // Hapus user yang terkait dengan komunitas ini dulu
        User::where('komunitas_id', $komunitas->id)->delete();

        // Kemudian hapus entitas komunitas
        $komunitas->delete();

        return redirect()->route('dashboard.komunitas.index')->with('success', 'Komunitas berhasil dihapus!');
    }

    /**
     * Setujui pendaftaran komunitas
     * status = 'approved' → komunitas bisa login
     */
    public function approve($userId)
    {
        $user = User::where('role', 'komunitas')->findOrFail($userId);
        $user->update(['status' => 'approved']);

        $namaKomunitas = $user->komunitas->nama_komunitas ?? 'Komunitas';

        return redirect()->route('dashboard.komunitas.index')
            ->with('success', 'Komunitas "' . $namaKomunitas . '" berhasil DISETUJUI. Akun komunitas sudah bisa login.');
    }

    /**
     * Tolak pendaftaran komunitas
     * status = 'rejected' → tidak bisa login
     */
    public function reject($userId)
    {
        $user = User::where('role', 'komunitas')->findOrFail($userId);
        $user->update(['status' => 'rejected']);

        $namaKomunitas = $user->komunitas->nama_komunitas ?? 'Komunitas';

        return redirect()->route('dashboard.komunitas.index')
            ->with('success', 'Pendaftaran komunitas "' . $namaKomunitas . '" DITOLAK.');
    }
}
