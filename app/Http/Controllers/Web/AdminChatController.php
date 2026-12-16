<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminChatController extends Controller
{
    /**
     * Daftar percakapan masuk dari komunitas ke Admin Pusat
     */
    public function index()
    {
        $adminId = Auth::id();

        // Tampilkan SEMUA komunitas agar admin bisa memulai percakapan dengan
        // siapa pun, bukan hanya yang sudah pernah mengirim pesan.
        $percakapans = User::where('role', 'komunitas')
            ->with('komunitas')
            ->get()
            ->map(function ($user) use ($adminId) {
                $pesanTerakhir = Chat::antara($adminId, $user->id)->latest()->first();

                $jumlahBelumDibaca = Chat::belumDibaca($adminId)
                    ->where('pengirim_id', $user->id)
                    ->count();

                return [
                    'user' => $user,
                    'pesan_terakhir' => $pesanTerakhir,
                    'belum_dibaca' => $jumlahBelumDibaca,
                ];
            })
            ->sortByDesc(fn ($item) => optional($item['pesan_terakhir'])->created_at)
            ->values();

        return view('dashboard.chat.index', compact('percakapans'));
    }

    /**
     * Thread percakapan Admin Pusat dengan satu user komunitas
     */
    public function show($userId)
    {
        $adminId = Auth::id();
        $lawanBicara = User::where('role', 'komunitas')->findOrFail($userId);

        $chats = Chat::where(function ($q) use ($lawanBicara, $adminId) {
            $q->where('pengirim_id', $adminId)->where('penerima_id', $lawanBicara->id);
        })->orWhere(function ($q) use ($lawanBicara, $adminId) {
            $q->where('pengirim_id', $lawanBicara->id)->where('penerima_id', $adminId);
        })->orderBy('created_at', 'asc')->get();

        // Tandai pesan masuk dari lawan bicara sebagai sudah dibaca
        Chat::where('pengirim_id', $lawanBicara->id)
            ->where('penerima_id', $adminId)
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return view('dashboard.chat.show', compact('chats', 'lawanBicara'));
    }

    /**
     * Kirim balasan pesan ke user komunitas
     */
    public function send(Request $request, $userId)
    {
        $request->validate([
            'pesan' => 'nullable|string|max:1000',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        if (!$request->filled('pesan') && !$request->hasFile('lampiran')) {
            return back()->with('error', 'Pesan atau lampiran tidak boleh kosong.');
        }

        $lawanBicara = User::where('role', 'komunitas')->findOrFail($userId);

        $data = [
            'pengirim_id' => Auth::id(),
            'penerima_id' => $lawanBicara->id,
            'pesan' => $request->pesan,
            'dibaca' => false,
        ];

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $data['lampiran'] = $file->store('chat_attachments', 'public');
            $data['tipe_lampiran'] = str_starts_with($file->getMimeType() ?? '', 'image/') ? 'image' : 'file';
        }

        Chat::create($data);

        return redirect()->route('dashboard.chat.show', $lawanBicara->id);
    }
}
