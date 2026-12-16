<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    /**
     * Tampilan daftar toko
     */
    public function index(Request $request)
    {
        $query = Toko::with(['user', 'komunitas'])->latest();

        // Filter berdasarkan jenis seller: independent (tanpa komunitas) atau komunitas
        if ($request->jenis === 'independent') {
            $query->whereHas('user', fn ($q) => $q->whereNull('komunitas_id'));
        } elseif ($request->jenis === 'komunitas') {
            $query->whereHas('user', fn ($q) => $q->whereNotNull('komunitas_id'));
        }

        $tokos = $query->paginate(10)->withQueryString();

        return view('dashboard.tokos.index', compact('tokos'));
    }

    /**
     * Form tambah toko: pilih dulu jenis seller (independent/komunitas)
     */
    public function create()
    {
        $independentSellers = User::where('role', 'seller')->whereNull('komunitas_id')->get();
        $komunitasSellers = User::where('role', 'seller')->whereNotNull('komunitas_id')
            ->with('komunitas')->orderBy('komunitas_id')->get();

        return view('dashboard.tokos.create', compact('independentSellers', 'komunitasSellers'));
    }

    /**
     * Simpan toko baru. komunitas_id toko selalu diturunkan dari komunitas_id
     * milik seller yang dipilih, bukan input bebas, supaya tidak mismatch.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'jenis_seller' => 'required|in:independent,komunitas',
            'user_id' => 'required|exists:users,id',
            'alamat' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $seller = User::where('role', 'seller')->findOrFail($request->user_id);

        if ($request->jenis_seller === 'independent' && !$seller->isSellerIndependent()) {
            return back()->withErrors(['user_id' => 'Seller yang dipilih bukan seller independent.'])->withInput();
        }
        if ($request->jenis_seller === 'komunitas' && !$seller->isSellerKomunitas()) {
            return back()->withErrors(['user_id' => 'Seller yang dipilih bukan seller komunitas.'])->withInput();
        }

        Toko::create([
            'nama_toko' => $request->nama_toko,
            'user_id' => $seller->id,
            'alamat' => $request->alamat,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status_verifikasi' => 1, // Otomatis aktif/diverifikasi
            'komunitas_id' => $seller->komunitas_id,
        ]);

        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil dibuat!');
    }

    /**
     * Form edit toko. Jenis seller melekat ke akun user pemilik (bukan ke toko),
     * jadi hanya seller dengan jenis yang sama yang bisa dipilih sebagai pengganti.
     */
    public function edit($id)
    {
        $toko = Toko::with('user')->findOrFail($id);

        $sellersSejenis = $toko->user->isSellerIndependent()
            ? User::where('role', 'seller')->whereNull('komunitas_id')->get()
            : User::where('role', 'seller')->where('komunitas_id', $toko->komunitas_id)->get();

        return view('dashboard.tokos.edit', compact('toko', 'sellersSejenis'));
    }

    /**
     * Update data toko
     */
    public function update(Request $request, $id)
    {
        $toko = Toko::with('user')->findOrFail($id);

        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'alamat' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $seller = User::where('role', 'seller')->findOrFail($request->user_id);

        // Jaga konsistensi: pengganti pemilik harus dari jenis seller yang sama dengan toko saat ini
        $jenisSemula = $toko->user->isSellerIndependent() ? 'independent' : 'komunitas';
        $jenisBaru = $seller->isSellerIndependent() ? 'independent' : 'komunitas';
        if ($jenisSemula !== $jenisBaru) {
            return back()->withErrors(['user_id' => 'Pemilik toko harus tetap dari jenis seller yang sama (Independent/Komunitas).'])->withInput();
        }

        $toko->update([
            'nama_toko' => $request->nama_toko,
            'user_id' => $seller->id,
            'alamat' => $request->alamat,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'komunitas_id' => $seller->komunitas_id,
        ]);

        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil diupdate!');
    }

    /**
     * Hapus toko
     */
    public function destroy($id)
    {
        Toko::findOrFail($id)->delete();

        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil dihapus!');
    }

    /**
     * Verifikasi Toko
     */
    public function verifikasi($id)
    {
        Toko::findOrFail($id)->update(['status_verifikasi' => 1]);

        return redirect()->route('dashboard.tokos.index')->with('success', 'Toko berhasil diverifikasi!');
    }
}
