<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class GuestChatController extends Controller
{
    /**
     * Show guest chat page
     */
    public function index()
    {
        return view('guest-chat');
    }

    /**
     * Initialize guest chat session
     */
    public function initiate(Request $request)
    {
        $request->validate([
            'guest_name' => 'required|string|max:255',
        ]);

        // Create or get guest session
        $guestId = session('guest_chat_id', 'guest_' . Str::random(16));
        session(['guest_chat_id' => $guestId]);
        session(['guest_name' => $request->guest_name]);

        // Create temporary guest user if not exists
        $guestUser = User::firstOrCreate(
            ['email' => $guestId . '@guest.cuciin.local'],
            [
                'name' => $request->guest_name,
                'password' => Hash::make(Str::random(32)),
                'role' => 'customer',
                'is_guest' => true,
            ]
        );

        // Create conversation if not exists
        $conversation = Conversation::firstOrCreate(
            ['user_id' => $guestUser->id],
            [
                'status' => Conversation::STATUS_OPEN,
                'last_message_at' => now(),
            ]
        );

        // Send welcome message from bot
        if ($conversation->messages()->count() === 0) {
            Message::create([
                'conversation_id' => $conversation->id,
                'sender_type' => Message::SENDER_BOT,
                'sender_id' => null,
                'message' => "Halo {$request->guest_name}! 👋\n\nSelamat datang di Dosbros. Ada yang bisa saya bantu?\n\nAnda bisa bertanya tentang:\n• Harga layanan\n• Jam operasional\n• Cara pemesanan\n• Dan lainnya",
            ]);
        }

        return response()->json([
            'success' => true,
            'conversation_id' => $conversation->id,
            'guest_name' => $request->guest_name,
        ]);
    }

    /**
     * Get conversation messages
     */
    public function getConversation()
    {
        $guestId = session('guest_chat_id');
        
        if (!$guestId) {
            return response()->json(['messages' => []]);
        }

        $guestUser = User::where('email', $guestId . '@guest.cuciin.local')->first();
        
        if (!$guestUser) {
            return response()->json(['messages' => []]);
        }

        $conversation = Conversation::where('user_id', $guestUser->id)->first();
        
        if (!$conversation) {
            return response()->json(['messages' => []]);
        }

        $messages = Message::where('conversation_id', $conversation->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'sender_type' => $message->sender_type,
                    'created_at' => $message->created_at->format('H:i'),
                ];
            });

        return response()->json(['messages' => $messages]);
    }

    /**
     * Send message and get bot reply
     */
    public function sendMessage(Request $request)
    {
        try {
            $request->validate([
                'message' => 'required|string|max:1000',
            ]);

            $guestId = session('guest_chat_id');

            if (!$guestId) {
                \Log::error('Guest chat: No guest_chat_id in session');
                return response()->json(['error' => 'Session not found'], 400);
            }

            $guestUser = User::where('email', $guestId . '@guest.cuciin.local')->first();

            if (!$guestUser) {
                \Log::error('Guest chat: Guest user not found', ['guest_id' => $guestId]);
                return response()->json(['error' => 'User not found'], 404);
            }

            $conversation = Conversation::where('user_id', $guestUser->id)->first();

            if (!$conversation) {
                \Log::error('Guest chat: Conversation not found', ['user_id' => $guestUser->id]);
                return response()->json(['error' => 'Conversation not found'], 404);
            }

            // Create user message
            $userMessage = Message::create([
                'conversation_id' => $conversation->id,
                'sender_type' => Message::SENDER_USER,
                'sender_id' => $guestUser->id,
                'message' => $request->message,
            ]);

            // Update conversation
            $conversation->update([
                'last_message_at' => now(),
                'status' => Conversation::STATUS_WAITING_ADMIN,
            ]);

            // Get bot reply
            $botReply = $this->getBotReply($request->message);

            $botMessage = null;
            if ($botReply) {
                $botMessage = Message::create([
                    'conversation_id' => $conversation->id,
                    'sender_type' => Message::SENDER_BOT,
                    'sender_id' => null,
                    'message' => $botReply,
                ]);

                $conversation->update(['last_message_at' => now()]);
            }

            $response = [
                'success' => true,
                'messages' => [
                    [
                        'id' => $userMessage->id,
                        'message' => $userMessage->message,
                        'sender_type' => 'user',
                        'created_at' => $userMessage->created_at->format('H:i'),
                    ],
                ],
            ];

            if ($botMessage) {
                $response['messages'][] = [
                    'id' => $botMessage->id,
                    'message' => $botMessage->message,
                    'sender_type' => 'bot',
                    'created_at' => $botMessage->created_at->format('H:i'),
                ];
            }

            return response()->json($response);
        } catch (\Exception $e) {
            \Log::error('Guest chat send message error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to send message',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get bot auto-reply based on message
     */
    private function getBotReply($message)
    {
        $message = strtolower($message);

        // Harga
        if (str_contains($message, 'harga') || str_contains($message, 'biaya') || str_contains($message, 'tarif')) {
            return "Berikut harga layanan kami:\n\n• Cuci Aja: Rp 5.000/kg\n• Cuci + Setrika: Rp 7.000/kg\n• Setrika Aja: Rp 4.000/kg\n\nMinimal order 3kg. Gratis antar-jemput! 🚚";
        }

        // Jam operasional
        if (str_contains($message, 'jam') || str_contains($message, 'buka') || str_contains($message, 'tutup') || str_contains($message, 'operasional')) {
            return "Jam operasional kami:\n\n• Senin - Jumat: 08:00 - 20:00\n• Sabtu: 08:00 - 18:00\n• Minggu: 09:00 - 17:00\n\nSiap melayani Anda! ⏰";
        }

        // Cara pesan
        if (str_contains($message, 'pesan') || str_contains($message, 'order') || str_contains($message, 'cara')) {
            return "Cara pemesanan mudah:\n\n1. Daftar/Login di website\n2. Pilih layanan yang diinginkan\n3. Tentukan jadwal jemput\n4. Kami akan jemput sepatu Anda\n5. Selesai! Tinggal tunggu bersih 😊";
        }

        // Lokasi
        if (str_contains($message, 'lokasi') || str_contains($message, 'alamat') || str_contains($message, 'dimana')) {
            return "Kami berlokasi di Bogor, Jawa Barat.\n\nLayanan antar-jemput gratis untuk area Bogor dan sekitarnya! 📍";
        }

        // Pembayaran
        if (str_contains($message, 'bayar') || str_contains($message, 'payment') || str_contains($message, 'transfer')) {
            return "Metode pembayaran:\n\n• QRIS\n• Transfer Bank (BCA, BNI, BRI, Mandiri)\n• Cash On Delivery (COD)\n\nPembayaran aman dan mudah! 💳";
        }

        // Default - forward to admin
        return "Terima kasih atas pertanyaan Anda. Admin kami akan segera membalas pesan Anda. Mohon ditunggu ya! 🙏";
    }
}

