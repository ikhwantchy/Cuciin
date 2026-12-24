<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Midtrans Core API client. Without a server key it runs in simulation mode:
 * it returns clearly fake codes, contacts nobody, and never reports a payment
 * as received.
 */
class MidtransService
{
    public const BANKS = ['bca', 'bni', 'bri', 'mandiri', 'permata'];

    public function isSimulation(): bool
    {
        return empty(config('midtrans.server_key'));
    }

    /**
     * @return array{order_id: string, transaction_id: ?string, qr_string: ?string, qr_url: ?string, simulation: bool}
     */
    public function createQrisPayment(Order $order): array
    {
        $orderId = $this->newOrderId($order);

        if ($this->isSimulation()) {
            return [
                'order_id' => $orderId,
                'transaction_id' => null,
                'qr_string' => 'SIMULASI PEMBAYARAN ' . $order->order_number,
                'qr_url' => null,
                'simulation' => true,
            ];
        }

        $response = $this->request('post', '/v2/charge', ['payment_type' => 'qris'] + $this->params($order, $orderId));

        return [
            'order_id' => $orderId,
            'transaction_id' => $response['transaction_id'] ?? null,
            'qr_string' => $response['qr_string'] ?? null,
            'qr_url' => collect($response['actions'] ?? [])->firstWhere('name', 'generate-qr-code')['url'] ?? null,
            'simulation' => false,
        ];
    }

    /**
     * @return array{order_id: string, transaction_id: ?string, bank: string, va_number: ?string, biller_code: ?string, simulation: bool}
     */
    public function createVaPayment(Order $order, string $bank): array
    {
        $orderId = $this->newOrderId($order);

        if ($this->isSimulation()) {
            return [
                'order_id' => $orderId,
                'transaction_id' => null,
                'bank' => $bank,
                'va_number' => str_pad((string) $order->id, 12, '0', STR_PAD_LEFT),
                'biller_code' => null,
                'simulation' => true,
            ];
        }

        $method = $bank === 'mandiri'
            ? ['payment_type' => 'echannel', 'echannel' => ['bill_info1' => 'Pembayaran', 'bill_info2' => $order->order_number]]
            : ['payment_type' => 'bank_transfer', 'bank_transfer' => ['bank' => $bank]];

        $response = $this->request('post', '/v2/charge', $method + $this->params($order, $orderId));

        return [
            'order_id' => $orderId,
            'transaction_id' => $response['transaction_id'] ?? null,
            'bank' => $bank,
            'va_number' => $response['va_numbers'][0]['va_number'] ?? $response['permata_va_number'] ?? $response['bill_key'] ?? null,
            'biller_code' => $response['biller_code'] ?? null,
            'simulation' => false,
        ];
    }

    /**
     * Transaction status as Midtrans names it: pending, settlement, expire, ...
     */
    public function transactionStatus(string $midtransOrderId): string
    {
        if ($this->isSimulation()) {
            return 'pending';
        }

        $response = $this->request('get', '/v2/' . rawurlencode($midtransOrderId) . '/status');

        return $this->effectiveStatus($response);
    }

    /**
     * A card capture only counts once the fraud check accepted it.
     */
    public function effectiveStatus(array $payload): string
    {
        $status = $payload['transaction_status'] ?? 'pending';

        if ($status === 'capture') {
            return ($payload['fraud_status'] ?? null) === 'accept' ? 'settlement' : 'pending';
        }

        return $status;
    }

    /**
     * Without a server key nothing can be verified, so everything is rejected.
     */
    public function hasValidSignature(array $payload): bool
    {
        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key'] as $key) {
            if (!is_string($payload[$key] ?? null)) {
                return false;
            }
        }

        if ($this->isSimulation()) {
            return false;
        }

        $expected = hash('sha512', $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . config('midtrans.server_key'));

        return hash_equals($expected, $payload['signature_key']);
    }

    // Midtrans rejects a reused order id, so every attempt gets a time suffix.
    private function newOrderId(Order $order): string
    {
        return $order->order_number . '-' . time();
    }

    public function orderNumberFrom(string $midtransOrderId): string
    {
        return preg_replace('/-\d{10}$/', '', $midtransOrderId);
    }

    private function params(Order $order, string $orderId): array
    {
        $order->loadMissing('customer');

        return [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round($order->final_amount),
            ],
            'customer_details' => array_filter([
                'first_name' => $order->customer->name ?? 'Pelanggan',
                'email' => $order->customer->email ?? null,
                'phone' => $order->customer->phone ?? null,
            ]),
        ];
    }

    private function request(string $method, string $path, array $data = []): array
    {
        $base = config('midtrans.is_production') ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';

        try {
            $response = Http::withBasicAuth(config('midtrans.server_key'), '')
                ->timeout(60)
                ->connectTimeout(30)
                ->acceptJson()
                ->asJson()
                ->$method($base . $path, $data);
        } catch (ConnectionException $e) {
            Log::error('Midtrans connection error: ' . $e->getMessage());
            throw new \RuntimeException('Tidak dapat terhubung ke server Midtrans.');
        }

        $body = $response->json() ?? [];

        // Midtrans reports many failures as HTTP 200 with an error status_code.
        if ($response->failed() || (int) ($body['status_code'] ?? 200) >= 400) {
            Log::error('Midtrans API error', ['status' => $body['status_code'] ?? $response->status(), 'message' => $body['status_message'] ?? null]);
            throw new \RuntimeException($body['status_message'] ?? 'Midtrans menolak permintaan.');
        }

        return $body;
    }
}
