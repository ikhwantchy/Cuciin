<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LiveChatController extends Controller
{
    /**
     * Show live chat page
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('admin.live-chat');
    }

    /**
     * Get list of conversations (JSON)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getConversations()
    {
        $conversations = Conversation::with(['user', 'lastMessage'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'conversations' => $conversations->map(function ($conversation) {
                return [
                    'id' => $conversation->id,
                    'user' => [
                        'id' => $conversation->user->id,
                        'name' => $conversation->user->name,
                        'email' => $conversation->user->email,
                    ],
                    'status' => $conversation->status,
                    'last_message' => $conversation->lastMessage ? [
                        'message' => \Str::limit($conversation->lastMessage->message, 50),
                        'created_at' => $conversation->lastMessage->created_at->diffForHumans(),
                    ] : null,
                    'last_message_at' => $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : null,
                    'unread_count' => 0, // TODO: implement unread count if needed
                ];
            }),
        ]);
    }

    /**
     * Get conversation detail with messages (JSON)
     * 
     * @param Conversation $conversation
     * @return \Illuminate\Http\JsonResponse
     */
    public function getConversation(Conversation $conversation)
    {
        $conversation->load(['user', 'messages.sender']);

        return response()->json([
            'success' => true,
            'conversation' => [
                'id' => $conversation->id,
                'status' => $conversation->status,
                'user' => [
                    'id' => $conversation->user->id,
                    'name' => $conversation->user->name,
                    'email' => $conversation->user->email,
                ],
            ],
            'messages' => $conversation->messages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'sender_type' => $message->sender_type,
                    'sender_name' => $message->sender_name,
                    'sender_photo' => $message->sender && $message->sender_type === 'admin' ? $message->sender->profile_picture : null,
                    'message' => $message->message,
                    'created_at' => $message->created_at->format('H:i'),
                    'created_at_full' => $message->created_at->toIso8601String(),
                ];
            }),
        ]);
    }

    /**
     * Send message as admin
     * 
     * @param Request $request
     * @param Conversation $conversation
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $admin = Auth::user();

        // Create admin message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => Message::SENDER_ADMIN,
            'sender_id' => $admin->id,
            'message' => $request->message,
        ]);

        // Update conversation status
        $conversation->update([
            'status' => Conversation::STATUS_HANDLED_ADMIN,
            'assigned_admin_id' => $admin->id,
        ]);

        $conversation->updateLastMessageTime();

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'sender_type' => $message->sender_type,
                'sender_name' => $message->sender_name,
                'sender_photo' => $admin->profile_picture,
                'message' => $message->message,
                'created_at' => $message->created_at->format('H:i'),
                'created_at_full' => $message->created_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * Update conversation status
     * 
     * @param Request $request
     * @param Conversation $conversation
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStatus(Request $request, Conversation $conversation)
    {
        $request->validate([
            'status' => 'required|in:open,waiting_admin,handled_admin,closed',
        ]);

        $conversation->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
        ]);
    }
}

