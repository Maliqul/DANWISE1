<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ChatController extends Controller
{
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
