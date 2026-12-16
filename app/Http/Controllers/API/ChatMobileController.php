<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Chat mobile untuk aplikasi Flutter: buyer <-> seller (dua arah).
 *
 * Memakai tabel `chats` yang sama dengan chat web, tetapi bentuk response-nya
 * mengikuti yang DIHARAPKAN aplikasi Flutter (sender_id, receiver_id, message,
 * image, is_read, created_at) agar tidak perlu banyak ubahan di sisi app.
 *
 * Berbeda dari ChatController (seller <-> admin/komunitas), controller ini
 * TIDAK membatasi lawan bicara — buyer dan seller bebas saling chat.
 */
class ChatMobileController extends Controller
{
    /** Kembalikan URL gambar: biarkan apa adanya jika sudah full URL. */
    private function imageUrl(?string $lampiran): ?string
    {
        if (!$lampiran) {
            return null;
        }
        if (str_starts_with($lampiran, 'http://') || str_starts_with($lampiran, 'https://')) {
            return $lampiran;
        }
        return Storage::disk('public')->url($lampiran);
    }

    /** Nama tampilan: nama toko untuk seller, nama biasa untuk lainnya. */
    private function displayName(User $u): string
    {
        return ($u->role === 'seller' && !empty($u->store_name)) ? $u->store_name : $u->name;
    }

    /**
     * GET /api/chat/conversations
     * Daftar percakapan user yang sedang login.
     */
    public function conversations()
    {
        $me = Auth::user();

        $lawanIds = Chat::where('pengirim_id', $me->id)
            ->orWhere('penerima_id', $me->id)
            ->get(['pengirim_id', 'penerima_id'])
            ->map(fn ($c) => $c->pengirim_id === $me->id ? $c->penerima_id : $c->pengirim_id)
            ->unique()
            ->values();

        $data = User::whereIn('id', $lawanIds)
            ->get()
            ->map(function ($user) use ($me) {
                $terakhir = Chat::antara($me->id, $user->id)->latest()->first();
                $lastMessage = $terakhir
                    ? ($terakhir->pesan ?: ($terakhir->lampiran ? '[Gambar]' : ''))
                    : '';

                return [
                    'other_user_id' => (string) $user->id,
                    'other_user_name' => $user->name,
                    'other_user_store' => $user->store_name,
                    'other_user_role' => $user->role,
                    'last_message' => $lastMessage,
                    'last_message_time' => optional($terakhir->created_at ?? null)->toIso8601String(),
                    'last_sender_id' => $terakhir ? (string) $terakhir->pengirim_id : '',
                    'unread_count' => Chat::where('pengirim_id', $user->id)
                        ->where('penerima_id', $me->id)
                        ->where('dibaca', false)
                        ->count(),
                ];
            })
            ->sortByDesc('last_message_time')
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Daftar percakapan berhasil diambil',
            'data' => $data,
        ]);
    }

    /**
     * GET /api/chat/messages?other_user_id=X
     * Thread pesan dengan satu lawan bicara.
     */
    public function messages(Request $request)
    {
        $me = Auth::user();
        $otherId = $request->query('other_user_id');

        if (!$otherId) {
            return response()->json([
                'success' => false,
                'message' => 'other_user_id wajib diisi',
                'data' => [],
            ], 422);
        }

        $data = Chat::antara($me->id, $otherId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn ($c) => [
                'id' => (string) $c->id,
                'sender_id' => (string) $c->pengirim_id,
                'receiver_id' => (string) $c->penerima_id,
                'message' => $c->pesan ?? '',
                'image' => $this->imageUrl($c->lampiran),
                'is_read' => $c->dibaca ? '1' : '0',
                'created_at' => optional($c->created_at)->toIso8601String(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil diambil',
            'data' => $data,
        ]);
    }

    /**
     * POST /api/chat/send   body: receiver_id, message, image?
     */
    public function send(Request $request)
    {
        $me = Auth::user();

        $request->validate([
            'receiver_id' => 'required|integer|exists:users,id',
            'message' => 'nullable|string|max:2000',
            'image' => 'nullable|string',
        ]);

        $receiverId = (int) $request->input('receiver_id');
        $message = $request->input('message');
        $image = $request->input('image');

        if ($receiverId === (int) $me->id) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa mengirim pesan ke diri sendiri',
            ], 422);
        }

        if (($message === null || $message === '') && ($image === null || $image === '')) {
            return response()->json([
                'success' => false,
                'message' => 'Pesan atau gambar tidak boleh kosong',
            ], 422);
        }

        $chat = Chat::create([
            'pengirim_id' => $me->id,
            'penerima_id' => $receiverId,
            'pesan' => $message,
            'lampiran' => $image ?: null,
            'tipe_lampiran' => $image ? 'image' : null,
            'dibaca' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim',
            'data' => [
                'id' => (string) $chat->id,
                'sender_id' => (string) $chat->pengirim_id,
                'receiver_id' => (string) $chat->penerima_id,
                'message' => $chat->pesan ?? '',
                'image' => $this->imageUrl($chat->lampiran),
                'is_read' => '0',
                'created_at' => optional($chat->created_at)->toIso8601String(),
            ],
        ], 201);
    }

    /**
     * PUT /api/chat/read   body: other_user_id
     * Tandai pesan masuk dari lawan bicara sebagai sudah dibaca.
     */
    public function read(Request $request)
    {
        $me = Auth::user();
        $otherId = $request->input('other_user_id');

        if ($otherId) {
            Chat::where('pengirim_id', $otherId)
                ->where('penerima_id', $me->id)
                ->where('dibaca', false)
                ->update(['dibaca' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesan ditandai sudah dibaca',
        ]);
    }

    /**
     * GET /api/chat/users?search=...
     * Cari user (buyer & seller) berdasarkan nama atau nama toko,
     * untuk memulai chat baru. Tidak termasuk diri sendiri.
     */
    public function searchUsers(Request $request)
    {
        $me = Auth::user();
        $q = trim((string) $request->query('search', ''));

        $query = User::where('id', '!=', $me->id)
            ->where('status', 'approved')
            ->whereIn('role', ['buyer', 'seller']);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhereHas('tokos', fn ($t) => $t->where('nama_toko', 'like', "%{$q}%"));
            });
        }

        $data = $query->orderBy('name')
            ->limit(30)
            ->get()
            ->map(fn ($u) => [
                'id' => (string) $u->id,
                'name' => $u->name,
                'store_name' => $u->store_name,
                'role' => $u->role,
                'display_name' => $this->displayName($u),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Daftar user berhasil diambil',
            'data' => $data,
        ]);
    }
}
