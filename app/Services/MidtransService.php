<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Midtrans\CoreApi;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
        
        // Set proper cURL options for both development and production
        Config::$curlOptions = [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_FOLLOWLOCATION => true,
        ];
        
        // Set CA certificate bundle if available (Windows fix)
        $caPath = ini_get('curl.cainfo');
        if (empty($caPath) || !file_exists($caPath)) {
            // Common CA bundle locations
            $caPaths = [
                'C:/xampp/php/extras/ssl/cacert.pem',
                'C:/laragon/etc/ssl/cacert.pem',
                base_path('cacert.pem'),
            ];
            foreach ($caPaths as $path) {
                if (file_exists($path)) {
                    Config::$curlOptions[CURLOPT_CAINFO] = $path;
                    break;
                }
            }
        }
    }

    public function createTransaction($order)
    {
        // Load order items with service
        $order->load('items.service', 'customer.user');
        
        // Validate order has items
        if ($order->items->isEmpty()) {
            throw new \Exception('Order tidak memiliki item.');
        }
        
        // Get customer info
        $customer = $order->customer;
        $user = $customer->user ?? null;
        
        // Build item details from order items
        $itemDetails = [];
        
        // Add each order item
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => 'item_' . $item->id,
                'price' => (int) $item->total_price, // Use total price as single unit
                'quantity' => 1, // Always 1 since price is already total
                'name' => $item->item_name ?? ($item->service->name ?? 'Laundry Item'),
            ];
        }
        
        // Add fees if any
        if ($order->admin_fee > 0) {
            $itemDetails[] = [
                'id' => 'admin_fee',
                'price' => (int) $order->admin_fee,
                'quantity' => 1,
                'name' => 'Biaya Admin',
            ];
        }

        if ($order->delivery_fee > 0) {
            $itemDetails[] = [
                'id' => 'delivery_fee',
                'price' => (int) $order->delivery_fee,
                'quantity' => 1,
                'name' => 'Biaya Antar',
            ];
        }

        if ($order->discount > 0) {
            $itemDetails[] = [
                'id' => 'discount',
                'price' => -(int) $order->discount,
                'quantity' => 1,
                'name' => 'Diskon',
            ];
        }
        
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->final_amount,
            ],
            'customer_details' => [
                'first_name' => $customer->name ?? 'Customer',
                'email' => $user->email ?? 'customer@laundry.com',
                'phone' => $customer->phone ?? '08123456789',
            ],
            'item_details' => $itemDetails,
        ];

        // Log params for debugging
        \Log::info('Midtrans Transaction Params:', $params);
        
        // Calculate sum for validation
        $itemSum = array_reduce($itemDetails, function($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);
        
        \Log::info('Item details sum: ' . $itemSum . ', Gross amount: ' . $order->final_amount);
        
        // Validate sum matches
        if ($itemSum != $order->final_amount) {
            \Log::warning('Item sum mismatch! Adjusting...');
            // Add adjustment item if there's a mismatch
            $diff = (int)$order->final_amount - $itemSum;
            if ($diff != 0) {
                $itemDetails[] = [
                    'id' => 'adjustment',
                    'price' => $diff,
                    'quantity' => 1,
                    'name' => 'Penyesuaian',
                ];
                $params['item_details'] = $itemDetails;
            }
        }
        
        try {
            // Use custom HTTP request to avoid Midtrans SDK cURL issues
            $response = $this->callMidtransApi($params);
            \Log::info('Midtrans Snap Response:', (array) $response);
            return (object) $response;
        } catch (\Exception $e) {
            \Log::error('Midtrans Snap::createTransaction Error: ' . $e->getMessage());
            \Log::error('Error Code: ' . $e->getCode());
            \Log::error('Error File: ' . $e->getFile() . ':' . $e->getLine());
            throw $e;
        }
    }

    /**
     * Call Midtrans Snap API directly using Laravel HTTP client
     * This avoids cURL SSL issues in the Midtrans PHP SDK
     */
    private function callMidtransApi($params)
    {
        $serverKey = config('midtrans.server_key');
        $isProduction = config('midtrans.is_production');
        
        $url = $isProduction 
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
        
        try {
            $response = \Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')
                ->withOptions([
                    'verify' => false, // Disable SSL verification for development
                    'timeout' => 60,
                    'connect_timeout' => 30,
                ])
                ->acceptJson()
                ->asJson()
                ->post($url, $params);
            
            if ($response->successful()) {
                return $response->json();
            }
            
            $errorBody = $response->json();
            $errorMessage = $errorBody['error_messages'][0] ?? ($errorBody['status_message'] ?? 'Unknown error');
            throw new \Exception('Midtrans API Error: ' . $errorMessage);
            
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            \Log::error('Midtrans Connection Error: ' . $e->getMessage());
            throw new \Exception('Tidak dapat terhubung ke server Midtrans. Periksa koneksi internet Anda.');
        }
    }

    /**
     * Create QRIS payment directly
     */
    public function createQrisPayment($order, $customOrderId = null)
    {
        $order->load('items.service', 'customer');
        
        $params = $this->buildTransactionParams($order, $customOrderId);
        $params['payment_type'] = 'qris';
        
        try {
            return (object) $this->callCoreApi($params);
        } catch (\Exception $e) {
            \Log::error('QRIS Payment Error: ' . $e->getMessage());
            throw new \Exception('Gagal membuat pembayaran QRIS. Silakan coba lagi atau pilih metode pembayaran lain.');
        }
    }

    /**
     * Create VA payment directly
     */
    public function createVaPayment($order, $bank = 'bca', $customOrderId = null)
    {
        $order->load('items.service', 'customer');
        
        $params = $this->buildTransactionParams($order, $customOrderId);
        $params['payment_type'] = 'bank_transfer';
        $params['bank_transfer'] = [
            'bank' => $bank
        ];
        
        try {
            return (object) $this->callCoreApi($params);
        } catch (\Exception $e) {
            \Log::error('VA Payment Error: ' . $e->getMessage());
            throw new \Exception('Gagal membuat Virtual Account. Silakan coba lagi atau pilih metode pembayaran lain.');
        }
    }

    /**
     * Call Midtrans Core API directly using Laravel HTTP client
     * This avoids cURL SSL issues in the Midtrans PHP SDK
     */
    private function callCoreApi($params)
    {
        $serverKey = config('midtrans.server_key');
        $isProduction = config('midtrans.is_production');
        
        $url = $isProduction 
            ? 'https://api.midtrans.com/v2/charge'
            : 'https://api.sandbox.midtrans.com/v2/charge';
        
        try {
            $response = \Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')
                ->withOptions([
                    'verify' => false,
                    'timeout' => 60,
                    'connect_timeout' => 30,
                ])
                ->acceptJson()
                ->asJson()
                ->post($url, $params);
            
            if ($response->successful()) {
                return $response->json();
            }
            
            $errorBody = $response->json();
            $errorMessage = $errorBody['error_messages'][0] ?? ($errorBody['status_message'] ?? 'Unknown error');
            throw new \Exception('Midtrans Core API Error: ' . $errorMessage);
            
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            \Log::error('Midtrans Core API Connection Error: ' . $e->getMessage());
            throw new \Exception('Tidak dapat terhubung ke server Midtrans. Periksa koneksi internet Anda.');
        }
    }

    /**
     * Build transaction parameters
     */
    private function buildTransactionParams($order, $customOrderId = null)
    {
        $service = $order->items->first()?->service;
        $serviceName = $service ? $service->name : 'Laundry Service';
        
        // Use custom order ID if provided, otherwise use order number
        $orderId = $customOrderId ?? $order->order_number;
        
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $order->final_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer->name,
                'email' => $order->customer->email ?? 'customer@laundry.com',
                'phone' => $order->customer->phone ?? '08123456789',
            ],
            'item_details' => [[
                'id' => 'service_' . ($service->id ?? 1),
                'price' => (int) ($order->subtotal ?? $order->total_amount),
                'quantity' => 1,
                'name' => $serviceName . ' - ' . ($order->actual_weight ?? $order->total_weight) . ' kg',
            ]],
        ];

        if ($order->admin_fee > 0) {
            $params['item_details'][] = [
                'id' => 'admin_fee',
                'price' => (int) $order->admin_fee,
                'quantity' => 1,
                'name' => 'Biaya Admin',
            ];
        }

        if ($order->delivery_fee > 0) {
            $params['item_details'][] = [
                'id' => 'delivery_fee',
                'price' => (int) $order->delivery_fee,
                'quantity' => 1,
                'name' => 'Biaya Antar',
            ];
        }

        if ($order->discount > 0) {
            $params['item_details'][] = [
                'id' => 'discount',
                'price' => -(int) $order->discount,
                'quantity' => 1,
                'name' => 'Diskon',
            ];
        }

        return $params;
    }

    public function getTransactionStatus($orderId)
    {
        $serverKey = config('midtrans.server_key');
        $isProduction = config('midtrans.is_production');
        
        $url = $isProduction 
            ? "https://api.midtrans.com/v2/{$orderId}/status"
            : "https://api.sandbox.midtrans.com/v2/{$orderId}/status";
        
        try {
            $response = \Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')
                ->withOptions([
                    'verify' => false,
                    'timeout' => 60,
                    'connect_timeout' => 30,
                ])
                ->acceptJson()
                ->get($url);
            
            if ($response->successful()) {
                return (object) $response->json();
            }
            
            $errorBody = $response->json();
            $errorMessage = $errorBody['error_messages'][0] ?? ($errorBody['status_message'] ?? 'Unknown error');
            throw new \Exception('Midtrans Status API Error: ' . $errorMessage);
            
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            \Log::error('Midtrans Status API Connection Error: ' . $e->getMessage());
            throw new \Exception('Tidak dapat terhubung ke server Midtrans. Periksa koneksi internet Anda.');
        }
    }
}
