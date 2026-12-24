<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\ChatBotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    protected $chatBotService;

    public function __construct(ChatBotService $chatBotService)
    {
        $this->chatBotService = $chatBotService;
    }

    /**
     * Get or create conversation for current user
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getConversation()
    {
        $user = Auth::user();

        // Find LATEST conversation (not just active) - FIX for duplicate conversations
        $conversation = Conversation::where('user_id', $user->id)
            ->orderBy('updated_at', 'desc')
            ->first();

        // Only create new if no conversation exists at all
        if (!$conversation) {
            $conversation = Conversation::create([
                'user_id' => $user->id,
                'status' => Conversation::STATUS_OPEN,
                'last_message_at' => now(),
            ]);
        }

        // If conversation is closed, reopen it
        if ($conversation->status === Conversation::STATUS_CLOSED) {
            $conversation->update(['status' => Conversation::STATUS_OPEN]);
        }

        // Load messages (latest 50, ordered chronologically)
        $messages = $conversation->messages()
            ->with('sender')
            ->oldest()
            ->take(50)
            ->get();

        // Get admin info for chat header
        $admin = \App\Models\User::where('role', 'admin')->first();
        $adminInfo = [
            'name' => $admin ? $admin->name : 'Admin Dosbros',
            'photo' => $admin && $admin->profile_photo ? asset('storage/' . $admin->profile_photo) : null,
            'email' => $admin ? $admin->email : null,
        ];

        return response()->json([
            'success' => true,
            'conversation' => [
                'id' => $conversation->id,
                'status' => $conversation->status,
            ],
            'admin' => $adminInfo,
            'messages' => $messages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'sender_type' => $message->sender_type,
                    'sender_name' => $message->sender_name,
                    'message' => $message->message,
                    'created_at' => $message->created_at->format('H:i'),
                    'created_at_full' => $message->created_at->toIso8601String(),
                ];
            }),
        ]);
    }

    /**
     * Send message from user
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $user = Auth::user();

        // Get latest conversation or create new
        $conversation = Conversation::where('user_id', $user->id)
            ->orderBy('updated_at', 'desc')
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user_id' => $user->id,
                'status' => Conversation::STATUS_OPEN,
                'last_message_at' => now(),
            ]);
        }

        // Save user message
        $userMessage = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => Message::SENDER_USER,
            'sender_id' => $user->id,
            'message' => $request->message,
        ]);

        // Update conversation timestamp
        $conversation->updateLastMessageTime();

        // Try to get bot response
        $botResponse = $this->chatBotService->respond($user, $conversation, $request->message);

        $botMessage = null;

        if ($botResponse) {
            // Bot has answer - save bot message
            $botMessage = Message::create([
                'conversation_id' => $conversation->id,
                'sender_type' => Message::SENDER_BOT,
                'sender_id' => null,
                'message' => $botResponse,
            ]);

            $conversation->updateLastMessageTime();
        } else {
            // Bot cannot answer - mark as waiting for admin
            $conversation->update([
                'status' => Conversation::STATUS_WAITING_ADMIN,
            ]);

            // Optional: send a message that admin will respond
            $botMessage = Message::create([
                'conversation_id' => $conversation->id,
                'sender_type' => Message::SENDER_BOT,
                'sender_id' => null,
                'message' => "Pertanyaan Anda akan segera dijawab oleh admin kami. Mohon tunggu sebentar... 🙏",
            ]);

            $conversation->updateLastMessageTime();
        }

        // Return response
        return response()->json([
            'success' => true,
            'user_message' => [
                'id' => $userMessage->id,
                'sender_type' => $userMessage->sender_type,
                'sender_name' => $userMessage->sender_name,
                'message' => $userMessage->message,
                'created_at' => $userMessage->created_at->format('H:i'),
                'created_at_full' => $userMessage->created_at->toIso8601String(),
            ],
            'bot_message' => $botMessage ? [
                'id' => $botMessage->id,
                'sender_type' => $botMessage->sender_type,
                'sender_name' => $botMessage->sender_name,
                'message' => $botMessage->message,
                'created_at' => $botMessage->created_at->format('H:i'),
                'created_at_full' => $botMessage->created_at->toIso8601String(),
            ] : null,
            'conversation_status' => $conversation->status,
        ]);
    }
}
