<?php

namespace App\Services;

use App\Models\User;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Service;

/**
 * ChatBot Service - Rule-based bot untuk menjawab pertanyaan user
 * 
 * Struktur ini siap untuk diganti dengan AI/LLM di masa depan
 * Untuk sekarang menggunakan keyword matching sederhana
 */
class ChatBotService
{
    /**
     * Generate response berdasarkan pesan user
     * 
     * @param User $user
     * @param Conversation $conversation
     * @param string $message
     * @return string|null Return null jika bot tidak bisa menjawab (butuh admin)
     */
    public function respond(User $user, Conversation $conversation, string $message): ?string
    {
        $message = strtolower(trim($message));

        // 1. Check untuk pertanyaan harga/layanan
        if ($this->containsKeywords($message, ['harga', 'biaya', 'tarif', 'price'])) {
            return $this->getServicePrices();
        }

        // 2. Check untuk status order
        if ($this->containsKeywords($message, ['status', 'pesanan', 'order', 'laundry'])) {
            return $this->getOrderStatus($user);
        }

        // 3. Check untuk jam operasional
        if ($this->containsKeywords($message, ['jam', 'buka', 'tutup', 'operasional'])) {
            return "Kami buka setiap hari:\n🕐 Senin - Jumat: 08:00 - 20:00\n🕐 Sabtu - Minggu: 09:00 - 18:00";
        }

        // 4. Check untuk lokasi/alamat
        if ($this->containsKeywords($message, ['alamat', 'lokasi', 'dimana', 'tempat'])) {
            return "📍 Alamat kami:\nJl. Contoh No. 123, Jakarta\n\nAnda juga bisa menggunakan layanan pickup & delivery kami!";
        }

        // 5. Check untuk cara order
        if ($this->containsKeywords($message, ['cara', 'pesan', 'order', 'bagaimana'])) {
            return "Cara pesan mudah:\n1️⃣ Klik 'Buat Pesanan Baru'\n2️⃣ Pilih layanan yang diinginkan\n3️⃣ Tentukan jadwal pickup\n4️⃣ Tunggu kurir menjemput\n5️⃣ Bayar setelah ditimbang";
        }

        // 6. Check untuk pembayaran
        if ($this->containsKeywords($message, ['bayar', 'payment', 'transfer', 'qris'])) {
            return "Metode pembayaran kami:\n💳 QRIS (semua e-wallet)\n🏦 Virtual Account (BCA, BNI, BRI, Mandiri, Permata)\n💰 Cash on Delivery (COD)\n📱 Invoice/Snap Midtrans";
        }

        // 7. Greeting responses
        if ($this->containsKeywords($message, ['halo', 'hai', 'hello', 'hi', 'pagi', 'siang', 'malam'])) {
            return "Halo! 👋 Saya Min-Ci, Virtual Assistant Cuciin.\n\nAda yang bisa saya bantu?\n\nAnda bisa tanya tentang:\n• Harga layanan\n• Status pesanan\n• Jam operasional\n• Cara pemesanan";
        }

        // 8. Thank you responses
        if ($this->containsKeywords($message, ['terima kasih', 'thanks', 'makasih', 'thank you'])) {
            return "Sama-sama! 😊 Senang bisa membantu. Ada yang lain?";
        }

        // Jika tidak ada yang cocok, return null (butuh admin)
        return null;
    }

    /**
     * Check if message contains any of the keywords
     */
    private function containsKeywords(string $message, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (str_contains($message, $keyword)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Get daftar harga layanan
     */
    private function getServicePrices(): string
    {
        try {
            $services = Service::where('status', 'active')->orderBy('name')->get();

            if ($services->isEmpty()) {
                // Fallback jika tidak ada data di database
                return "💰 Daftar Harga Layanan:\n\n" .
                       "• Cuci Aja: Rp 5.000/kg\n" .
                       "• Cuci + Setrika: Rp 7.000/kg\n" .
                       "• Setrika Aja: Rp 4.000/kg\n" .
                       "• Cuci Sepatu: Rp 25.000/pasang\n" .
                       "• Cuci Karpet: Rp 15.000/m²\n\n" .
                       "📝 Harga final akan dihitung setelah penimbangan.\n\n" .
                       "💡 Untuk info lebih detail, silakan hubungi admin kami.";
            }

            $response = "💰 Daftar Harga Layanan:\n\n";

            foreach ($services as $service) {
                $price = number_format($service->price, 0, ',', '.');
                $unit = $service->type === 'kg' ? '/kg' : '/pcs';
                $response .= "• {$service->name}: Rp {$price}{$unit}\n";
            }

            $response .= "\n📝 Harga final akan dihitung setelah penimbangan.";

            return $response;
        } catch (\Exception $e) {
            // Jika ada error, return pesan fallback
            return "Maaf, terjadi kesalahan saat mengambil data harga. Silakan hubungi admin untuk info lebih lanjut.";
        }
    }

    /**
     * Get status order terbaru user
     */
    private function getOrderStatus(User $user): string
    {
        $customer = $user->customer;

        if (!$customer) {
            return "Anda belum memiliki pesanan. Silakan buat pesanan baru!";
        }

        $latestOrder = $customer->orders()->latest()->first();

        if (!$latestOrder) {
            return "Anda belum memiliki pesanan. Silakan buat pesanan baru!";
        }

        $statusLabels = [
            'menunggu_penjemputan' => 'Menunggu Penjemputan',
            'sedang_dijemput' => 'Sedang Dijemput',
            'sedang_ditimbang' => 'Sedang Ditimbang',
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'dalam_proses' => 'Dalam Proses',
            'siap_diantar' => 'Siap Diantar',
            'dalam_pengantaran' => 'Dalam Pengantaran',
            'selesai' => 'Selesai',
            'batal' => 'Dibatalkan',
        ];

        $status = $statusLabels[$latestOrder->status] ?? $latestOrder->status;
        $orderNumber = $latestOrder->order_number;

        $response = "📦 Status Pesanan Terakhir:\n\n";
        $response .= "Kode: {$orderNumber}\n";
        $response .= "Status: {$status}\n";

        if ($latestOrder->final_amount > 0) {
            $amount = number_format($latestOrder->final_amount, 0, ',', '.');
            $response .= "Total: Rp {$amount}\n";
        }

        $response .= "\n💡 Cek detail lengkap di halaman 'Pesanan Saya'";

        return $response;
    }
}
