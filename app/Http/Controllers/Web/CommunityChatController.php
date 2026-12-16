<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use App\Models\Komunitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommunityChatController extends Controller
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
     * Pastikan seller yang diajak chat benar-benar binaan komunitas ini.
     */
    private function sellerBinaan($sellerId, $komunitasId): User
    {
        return User::where('role', 'seller')
            ->where('komunitas_id', $komunitasId)
            ->findOrFail($sellerId);
    }

    /**
     * Daftar seller binaan komunitas beserta pesan terakhir & jumlah belum dibaca.
     */
    public function index()
    {
        $komunitasId = $this->getKomunitasId();
        $komunitas = Komunitas::findOrFail($komunitasId);
        $meId = Auth::id();

        $sellers = User::where('role', 'seller')
            ->where('komunitas_id', $komunitasId)
            ->with('toko')
            ->get()
            ->map(function ($seller) use ($meId) {
                $pesanTerakhir = Chat::antara($meId, $seller->id)->latest()->first();
                $belumDibaca = Chat::belumDibaca($meId)
                    ->where('pengirim_id', $seller->id)
                    ->count();

                return [
                    'seller' => $seller,
                    'pesan_terakhir' => $pesanTerakhir,
                    'belum_dibaca' => $belumDibaca,
                ];
            })
            ->sortByDesc(fn ($item) => optional($item['pesan_terakhir'])->created_at)
            ->values();

        return view('komunitas.chat.index', compact('komunitas', 'sellers'));
    }

    /**
     * Thread percakapan komunitas dengan satu seller binaan.
     */
    public function show($sellerId)
    {
        $komunitasId = $this->getKomunitasId();
        $komunitas = Komunitas::findOrFail($komunitasId);
        $meId = Auth::id();

        $seller = $this->sellerBinaan($sellerId, $komunitasId);

        $chats = Chat::antara($meId, $seller->id)
            ->orderBy('created_at', 'asc')
            ->get();

        // Tandai pesan masuk dari seller sebagai sudah dibaca
        Chat::where('pengirim_id', $seller->id)
            ->where('penerima_id', $meId)
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return view('komunitas.chat.show', compact('komunitas', 'seller', 'chats'));
    }

    /**
     * Kirim pesan (teks dan/atau lampiran gambar/file) ke seller binaan.
     */
    public function send(Request $request, $sellerId)
    {
        $komunitasId = $this->getKomunitasId();
        $seller = $this->sellerBinaan($sellerId, $komunitasId);

        $request->validate([
            'pesan' => 'nullable|string|max:1000',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        if (!$request->filled('pesan') && !$request->hasFile('lampiran')) {
            return back()->with('error', 'Pesan atau lampiran tidak boleh kosong.');
        }

        $data = [
            'pengirim_id' => Auth::id(),
            'penerima_id' => $seller->id,
            'pesan' => $request->pesan,
            'dibaca' => false,
        ];

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $data['lampiran'] = $file->store('chat_attachments', 'public');
            $isImage = str_starts_with($file->getMimeType() ?? '', 'image/');
            $data['tipe_lampiran'] = $isImage ? 'image' : 'file';
        }

        Chat::create($data);

        return redirect()->route('komunitas.chat.show', $seller->id);
    }
}
