<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Toko;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Komunitas;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CommunityDashboardController extends Controller
{
    /**
     * KODINGAN INI UNTUK CONTEXT PENYARINGAN KOMUNITAS SECARA AMAN (ANTI LEAKING DATA)
     */
    private function getKomunitasId()
    {
        $user = Auth::user();
        if (!$user || !$user->komunitas_id) {
            abort(403, 'Akun Anda tidak terikat dengan Komunitas manapun.');
        }
        return $user->komunitas_id;
    }

    /**
     * Halaman Overview (Dashboard Utama)
     * KODINGAN INI UNTUK MERINGKAS DATA STATISTIK ANGGOTA KOMUNITAS
     */
    public function overview()
    {
        $komunitasId = $this->getKomunitasId();
        $komunitas = Komunitas::findOrFail($komunitasId);

        // Hitung statistik dengan kondisi filter keamanan WHERE komunitas_id
        $totalSellers = User::where('role', 'seller')
            ->where('komunitas_id', $komunitasId)
            ->where('status', 'approved')
            ->count();

        $totalProducts = Barang::whereHas('toko', function ($query) use ($komunitasId) {
            $query->where('komunitas_id', $komunitasId);
        })->count();

        $lowStockAlerts = Barang::whereHas('toko', function ($query) use ($komunitasId) {
            $query->where('komunitas_id', $komunitasId);
        })->where('stok', '<=', 5)->count();

        // 5 Transaksi terbaru milik anggota toko komunitas
        $recentTransactions = Transaksi::whereHas('toko', function ($query) use ($komunitasId) {
            $query->where('komunitas_id', $komunitasId);
        })
        ->with(['user', 'details.barang', 'toko'])
        ->latest()
        ->take(5)
        ->get();

        return view('komunitas.overview', compact('komunitas', 'totalSellers', 'totalProducts', 'lowStockAlerts', 'recentTransactions'));
    }

    /**
     * Halaman Profil Komunitas (Manajemen Profil)
     */
    public function profile()
    {
        $komunitasId = $this->getKomunitasId();
        $komunitas = Komunitas::findOrFail($komunitasId);

        return view('komunitas.profile', compact('komunitas'));
    }

    /**
     * Simpan Perubahan Profil Komunitas
     */
    public function profileUpdate(Request $request)
    {
        $komunitasId = $this->getKomunitasId();
        $komunitas = Komunitas::findOrFail($komunitasId);

        $request->validate([
            'nama_komunitas' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
        ]);

        $data = [
            'nama_komunitas' => $request->nama_komunitas,
            'deskripsi' => $request->deskripsi
        ];

        // Jika ada unggahan logo
        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($komunitas->logo && Storage::disk('public')->exists($komunitas->logo)) {
                Storage::disk('public')->delete($komunitas->logo);
            }
            $path = $request->file('logo')->store('komunitas_logos', 'public');
            $data['logo'] = $path;
        }

        // Jika ada unggahan banner
        if ($request->hasFile('banner')) {
            // Hapus banner lama jika ada
            if ($komunitas->banner && Storage::disk('public')->exists($komunitas->banner)) {
                Storage::disk('public')->delete($komunitas->banner);
            }
            $path = $request->file('banner')->store('komunitas_banners', 'public');
            $data['banner'] = $path;
        }

        $komunitas->update($data);

        return redirect()->route('komunitas.profile')->with('success', 'Profil komunitas berhasil diperbarui!');
    }

    /**
     * Halaman Seller Approval (Manajemen Anggota)
     */
    public function sellerApproval()
    {
        $komunitasId = $this->getKomunitasId();
        $komunitas = Komunitas::findOrFail($komunitasId);

        // Menampilkan seller di bawah komunitas bersangkutan
        $sellers = User::where('role', 'seller')
            ->where('komunitas_id', $komunitasId)
            ->with('tokos')
            ->latest()
            ->paginate(10);

        return view('komunitas.seller_approval', compact('komunitas', 'sellers'));
    }

    /**
     * Setujui Seller
     */
    public function sellerApprove($id)
    {
        $komunitasId = $this->getKomunitasId();
        
        // Filter WHERE komunitas_id untuk memastikan keamanan data
        $seller = User::where('role', 'seller')
            ->where('komunitas_id', $komunitasId)
            ->findOrFail($id);

        $seller->update(['status' => 'approved']);

        // Verifikasi toko milik seller tersebut secara otomatis
        Toko::where('user_id', $seller->id)
            ->where('komunitas_id', $komunitasId)
            ->update(['status_verifikasi' => 1]);

        return redirect()->route('komunitas.seller_approval')->with('success', 'Pendaftaran penjual disetujui!');
    }

    /**
     * Tolak/Reject Seller
     */
    public function sellerReject($id)
    {
        $komunitasId = $this->getKomunitasId();
        
        $seller = User::where('role', 'seller')
            ->where('komunitas_id', $komunitasId)
            ->findOrFail($id);

        $seller->update(['status' => 'rejected']);

        return redirect()->route('komunitas.seller_approval')->with('success', 'Pendaftaran penjual ditolak.');
    }

    /**
     * Halaman Product Monitoring (Pemantauan Produk)
     */
    public function productMonitoring()
    {
        $komunitasId = $this->getKomunitasId();
        $komunitas = Komunitas::findOrFail($komunitasId);

        // Join query untuk memantau produk toko di bawah komunitas ini
        $products = Barang::whereHas('toko', function ($query) use ($komunitasId) {
            $query->where('komunitas_id', $komunitasId);
        })
        ->with('toko')
        ->latest()
        ->paginate(10);

        return view('komunitas.product_monitoring', compact('komunitas', 'products'));
    }

    /**
     * Halaman Help Center (Obrolan Chat ke Admin)
     */
    public function helpCenter()
    {
        $komunitasId = $this->getKomunitasId();
        $komunitas = Komunitas::findOrFail($komunitasId);
        $user = Auth::user();

        // Cari admin pusat pertama untuk diajak chat
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $chats = collect();
            return view('komunitas.help_center', compact('komunitas', 'chats'))->with('error', 'Admin Pusat belum terdaftar.');
        }

        // Ambil riwayat chat antara komunitas ini dengan admin
        $chats = Chat::where(function ($query) use ($user, $admin) {
            $query->where('pengirim_id', $user->id)
                  ->where('penerima_id', $admin->id);
        })->orWhere(function ($query) use ($user, $admin) {
            $query->where('pengirim_id', $admin->id)
                  ->where('penerima_id', $user->id);
        })
        ->orderBy('created_at', 'asc')
        ->get();

        return view('komunitas.help_center', compact('komunitas', 'chats', 'admin'));
    }

    /**
     * Kirim Pesan Chat Baru
     */
    public function sendChat(Request $request)
    {
        $request->validate([
            'pesan' => 'nullable|string|max:1000',
            'penerima_id' => 'required|exists:users,id',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        if (!$request->filled('pesan') && !$request->hasFile('lampiran')) {
            return back()->with('error', 'Pesan atau lampiran tidak boleh kosong.');
        }

        $user = Auth::user();

        $data = [
            'pengirim_id' => $user->id,
            'penerima_id' => $request->penerima_id,
            'pesan' => $request->pesan,
        ];

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $data['lampiran'] = $file->store('chat_attachments', 'public');
            $data['tipe_lampiran'] = str_starts_with($file->getMimeType() ?? '', 'image/') ? 'image' : 'file';
        }

        Chat::create($data);

        return redirect()->route('komunitas.help_center')->with('success', 'Pesan berhasil dikirim!');
    }
}
