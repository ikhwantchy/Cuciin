<?php

namespace App\Services;

use App\Models\User;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Service;
use App\Models\SiteSetting;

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
        if ($this->containsKeywords(strtolower($message), ['status', 'pesanan saya', 'order saya', 'sampai mana'])) {
            return $this->getOrderStatus($user);
        }

        return $this->publicReply($message);
    }

    /**
     * Answers that need no account. Null means an admin has to reply.
     */
    public function publicReply(string $message): ?string
    {
        $message = strtolower(trim($message));
        $site = SiteSetting::values();

        return match (true) {
            $this->containsKeywords($message, ['harga', 'biaya', 'tarif', 'price']) => $this->getServicePrices(),
            $this->containsKeywords($message, ['status', 'lacak', 'sampai mana']) => "Cek status pesanan di menu Lacak Pesanan dengan kode ORD-xxxxxxxx.",
            $this->containsKeywords($message, ['jam buka', 'jam operasional', 'jam berapa', 'buka', 'tutup']) => "Jam buka kami:\n{$site['hours']}",
            $this->containsKeywords($message, ['alamat', 'lokasi', 'dimana', 'di mana', 'jemput']) => "Alamat outlet:\n{$site['address']}\n\n{$site['pickup_area']}.",
            $this->containsKeywords($message, ['bayar', 'payment', 'transfer', 'qris']) => "Metode pembayaran:\n- QRIS\n- Virtual Account (BCA, BNI, BRI, Mandiri, Permata)\n- Tunai ke kurir atau di outlet",
            $this->containsKeywords($message, ['cara', 'pesan', 'order', 'bagaimana']) => "Cara pesan:\n1. Buka menu Pesan, pilih layanan dan jumlahnya\n2. Pilih dijemput atau antar sendiri\n3. Isi alamat dan jadwal, lalu lihat totalnya\n4. Masuk atau daftar, lalu pilih cara bayar",
            $this->containsKeywords($message, ['halo', 'hai', 'hello', 'pagi', 'siang', 'malam']) => "Halo! Saya Asisten Virtual Dosbros.\n\nAnda bisa tanya tentang harga layanan, jam buka, alamat outlet, cara pesan, atau pembayaran.",
            $this->containsKeywords($message, ['terima kasih', 'thanks', 'makasih', 'thank you']) => 'Sama-sama! Ada lagi yang bisa dibantu?',
            default => null,
        };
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
        $lines = Service::orderable()->get()->map(fn (Service $service) => sprintf(
            '- %s: %sRp %s/%s',
            $service->name,
            $service->price_from ? 'mulai ' : '',
            number_format($service->price, 0, ',', '.'),
            $service->unit
        ));

        return $lines->isEmpty()
            ? 'Daftar harga sedang diperbarui. Admin kami akan membantu Anda.'
            : "Daftar harga:\n" . $lines->implode("\n") . "\n\nHarga \"mulai\" dipastikan setelah barang kami cek.";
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

        $status = $latestOrder->status_label;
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
