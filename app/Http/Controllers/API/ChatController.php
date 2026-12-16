<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * API Chat.
 *
 * Controller ini menampung DUA kelompok endpoint:
 *
 * 1) Chat SELLER <-> admin/komunitas (versi lokal / web).
 *    Memakai kolom Indonesia: pengirim_id, penerima_id, pesan, lampiran,
 *    tipe_lampiran, dibaca. Method: contacts(), index(), show(),
 *    sendToContact().
 *
 * 2) Chat aplikasi Flutter PEMBELI (versi remote commit 55fb7a9).
 *    Memakai kolom Inggris: sender_id, receiver_id, message, image, is_read.
 *    Method: conversations(), messages(), send(), read().
 *    JSON & signature method DIPERTAHANKAN PERSIS seperti versi remote.
 */
class ChatController extends Controller
{
    // =====================================================================
    // BAGIAN 1 — SELLER <-> admin/komunitas (versi lokal)
    // =====================================================================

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
     * Kirim pesan teks dan/atau lampiran (versi seller web).
     * Dulu bernama send(); di-rename jadi sendToContact() agar tidak bentrok
     * dengan send() versi remote (pembeli) di bawah.
     *
     * Lampiran bisa dikirim sebagai file multipart (`lampiran`) atau
     * string base64 (`lampiran_base64` + `lampiran_ext`, mis. "png"/"pdf").
     */
    public function sendToContact(Request $request, $userId)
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

    // =====================================================================
    // BAGIAN 2 — Aplikasi Flutter PEMBELI (versi remote 55fb7a9)
    // Dipertahankan PERSIS: URL, method, parameter, format respons JSON.
    // =====================================================================

    /**
     * Get list of conversations for a user.
     * GET /api/chat/conversations
     */
    public function conversations(Request $request)
    {
        $userId = $request->query('user_id') ?? auth()->id();

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User ID required'
            ], 400);
        }

        // Get the latest message ID for each conversation pair
        $latestMessageIds = Chat::select(DB::raw('MAX(id) as id'))
            ->where(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                      ->orWhere('receiver_id', $userId);
            })
            ->groupBy(DB::raw('CASE WHEN sender_id = ' . $userId . ' THEN receiver_id ELSE sender_id END'))
            ->pluck('id');

        $conversations = Chat::with(['sender.toko', 'receiver.toko'])
            ->whereIn('id', $latestMessageIds)
            ->get()
            ->map(function ($chat) use ($userId) {
                $isSender = $chat->sender_id == $userId;
                $otherUser = $isSender ? $chat->receiver : $chat->sender;

                // Count unread messages sent by the other user to this user
                $unreadCount = Chat::where('sender_id', $otherUser->id)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();

                return [
                    'other_user_id' => $otherUser->id,
                    'other_user_name' => $otherUser->name,
                    'other_user_role' => $otherUser->role,
                    'other_user_avatar' => $otherUser->profile_picture,
                    'other_user_store' => $otherUser->store_name,
                    'last_message' => $chat->message,
                    'last_message_time' => $chat->created_at->toDateTimeString(),
                    'last_sender_id' => $chat->sender_id,
                    'unread_count' => $unreadCount
                ];
            })
            ->sortByDesc('last_message_time')
            ->values();

        return response()->json([
            'success' => true,
            'data' => $conversations
        ]);
    }

    /**
     * Get messages history between two users.
     * GET /api/chat/messages
     */
    public function messages(Request $request)
    {
        $userId = $request->query('user_id') ?? auth()->id();
        $otherUserId = $request->query('other_user_id');

        if (!$userId || !$otherUserId) {
            return response()->json([
                'success' => false,
                'message' => 'Both user IDs required'
            ], 400);
        }

        $messages = Chat::where(function ($query) use ($userId, $otherUserId) {
            $query->where('sender_id', $userId)
                  ->where('receiver_id', $otherUserId);
        })->orWhere(function ($query) use ($userId, $otherUserId) {
            $query->where('sender_id', $otherUserId)
                  ->where('receiver_id', $userId);
        })
        ->orderBy('created_at', 'asc')
        ->get()
        ->map(function ($chat) {
            return [
                'id' => $chat->id,
                'sender_id' => $chat->sender_id,
                'receiver_id' => $chat->receiver_id,
                'message' => $chat->message ?? '',
                'image' => $chat->image,
                'is_read' => $chat->is_read ? 1 : 0,
                'created_at' => $chat->created_at->toDateTimeString(),
                'updated_at' => $chat->updated_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }

    /**
     * Send a new message.
     * POST /api/chat/send
     */
    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sender_id' => 'required',
            'receiver_id' => 'required',
            'message' => 'required_without:image|string|nullable',
            'image' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 400);
        }

        $chat = Chat::create([
            'sender_id' => $request->sender_id,
            'receiver_id' => $request->receiver_id,
            'message' => trim($request->message ?? ''),
            'image' => $request->image,
            'is_read' => false
        ]);

        // Fetch user names for compatibility with frontend expectations
        $sender = User::find($request->sender_id);
        $receiver = User::find($request->receiver_id);

        $responseData = [
            'id' => $chat->id,
            'sender_id' => $chat->sender_id,
            'receiver_id' => $chat->receiver_id,
            'message' => $chat->message ?? '',
            'image' => $chat->image,
            'is_read' => $chat->is_read ? "1" : "0",
            'created_at' => $chat->created_at->toDateTimeString(),
            'sender_name' => $sender->name ?? '',
            'receiver_name' => $receiver->name ?? ''
        ];

        return response()->json([
            'success' => true,
            'data' => $responseData
        ]);
    }

    /**
     * Mark messages between two users as read.
     * PUT /api/chat/read
     */
    public function read(Request $request)
    {
        $userId = $request->input('user_id') ?? auth()->id();
        $otherUserId = $request->input('other_user_id');

        if (!$userId || !$otherUserId) {
            return response()->json([
                'success' => false,
                'message' => 'Both user IDs required'
            ], 400);
        }

        $updated = Chat::where('sender_id', $otherUserId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'data' => [
                'updated' => $updated
            ]
        ]);
    }
}
