<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * API Chat untuk aplikasi mobile Seller (Flutter).
 *
 * Catatan integrasi: seller merupakan project terpisah yang akan dihubungkan
 * via ngrok/baseURL. Endpoint di sini memakai tabel `chats` yang sama dengan
 * sisi web (Admin & Komunitas), sehingga pesan tersimpan di database yang sama.
 */
class ChatController extends Controller
{
    /**
     * Daftar id user yang BOLEH diajak chat oleh user yang sedang login.
     * - Seller komunitas : akun komunitas penaungnya + admin
     * - Seller independent: admin saja
     */
    private function allowedContactIds(User $me): array
    {
        $ids = User::where('role', 'admin')->pluck('id')->all();

        if ($me->komunitas_id) {
            $komunitasIds = User::where('role', 'komunitas')
                ->where('komunitas_id', $me->komunitas_id)
                ->pluck('id')
                ->all();
            $ids = array_merge($ids, $komunitasIds);
        }

        return array_values(array_unique($ids));
    }

    /**
     * GET /api/seller/chat/contacts
     * Siapa saja yang bisa diajak chat oleh seller ini.
     */
    public function contacts()
    {
        $me = Auth::user();
        $contacts = User::whereIn('id', $this->allowedContactIds($me))
            ->get(['id', 'name', 'role']);

        return response()->json([
            'success' => true,
            'message' => 'Daftar kontak berhasil diambil',
            'data' => $contacts,
        ]);
    }

    /**
     * GET /api/seller/chat
     * Daftar percakapan (lawan bicara + pesan terakhir + jumlah belum dibaca).
     */
    public function index()
    {
        $me = Auth::user();

        $lawanIds = Chat::where('pengirim_id', $me->id)
            ->orWhere('penerima_id', $me->id)
            ->get(['pengirim_id', 'penerima_id'])
            ->map(fn ($c) => $c->pengirim_id === $me->id ? $c->penerima_id : $c->pengirim_id)
            ->unique()
            ->values();

        $percakapan = User::whereIn('id', $lawanIds)
            ->get(['id', 'name', 'role'])
            ->map(function ($user) use ($me) {
                $terakhir = Chat::antara($me->id, $user->id)->latest()->first();
                return [
                    'user' => $user,
                    'pesan_terakhir' => $terakhir,
                    'belum_dibaca' => Chat::belumDibaca($me->id)->where('pengirim_id', $user->id)->count(),
                ];
            })
            ->sortByDesc(fn ($item) => optional($item['pesan_terakhir'])->created_at)
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Daftar percakapan berhasil diambil',
            'data' => $percakapan,
        ]);
    }

    /**
     * GET /api/seller/chat/{userId}
     * Thread percakapan dengan satu user, sekaligus menandai pesan masuk terbaca.
     */
    public function show($userId)
    {
        $me = Auth::user();
        $lawan = User::findOrFail($userId);

        $chats = Chat::antara($me->id, $lawan->id)
            ->orderBy('created_at', 'asc')
            ->get();

        Chat::where('pengirim_id', $lawan->id)
            ->where('penerima_id', $me->id)
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Percakapan berhasil diambil',
            'data' => [
                'lawan_bicara' => $lawan->only(['id', 'name', 'role']),
                'chats' => $chats,
            ],
        ]);
    }

    /**
     * POST /api/seller/chat/{userId}
     * Kirim pesan teks dan/atau lampiran.
     * Lampiran bisa dikirim sebagai file multipart (`lampiran`) atau
     * string base64 (`lampiran_base64` + `lampiran_ext`, mis. "png"/"pdf").
     */
    public function send(Request $request, $userId)
    {
        $me = Auth::user();

        // Otorisasi: hanya boleh kirim ke kontak yang diizinkan
        if (!in_array((int) $userId, $this->allowedContactIds($me), true)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak diizinkan mengirim pesan ke user ini',
            ], 403);
        }

        $request->validate([
            'pesan' => 'nullable|string|max:1000',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,pdf,doc,docx,xls,xlsx|max:5120',
            'lampiran_base64' => 'nullable|string',
            'lampiran_ext' => 'nullable|string|max:5',
        ]);

        $lampiranPath = null;
        $tipeLampiran = null;

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $lampiranPath = $file->store('chat_attachments', 'public');
            $tipeLampiran = str_starts_with($file->getMimeType() ?? '', 'image/') ? 'image' : 'file';
        } elseif ($request->filled('lampiran_base64')) {
            $raw = $request->input('lampiran_base64');
            if (strpos($raw, 'base64,') !== false) {
                $raw = explode('base64,', $raw)[1];
            }
            $binary = base64_decode($raw, true);
            if ($binary === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data lampiran base64 tidak valid',
                ], 422);
            }
            $ext = strtolower($request->input('lampiran_ext', 'png'));
            $imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $tipeLampiran = in_array($ext, $imageExts, true) ? 'image' : 'file';
            $lampiranPath = 'chat_attachments/' . $me->id . '_' . uniqid() . '.' . $ext;
            Storage::disk('public')->put($lampiranPath, $binary);
        }

        if (!$request->filled('pesan') && !$lampiranPath) {
            return response()->json([
                'success' => false,
                'message' => 'Pesan atau lampiran tidak boleh kosong',
            ], 422);
        }

        $chat = Chat::create([
            'pengirim_id' => $me->id,
            'penerima_id' => (int) $userId,
            'pesan' => $request->pesan,
            'lampiran' => $lampiranPath,
            'tipe_lampiran' => $tipeLampiran,
            'dibaca' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim',
            'data' => $chat,
        ], 201);
    }
}
