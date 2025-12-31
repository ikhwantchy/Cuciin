<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected $serverKey;
    protected $clientKey;
    protected $isProduction;
    protected $isMockMode;

    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key');
        $this->clientKey = config('midtrans.client_key');
        $this->isProduction = config('midtrans.is_production', false);
        
        // Mock mode if no server key configured
        $this->isMockMode = empty($this->serverKey);
        
        if (!$this->isMockMode) {
            \Midtrans\Config::$serverKey = $this->serverKey;
            \Midtrans\Config::$isProduction = $this->isProduction;
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;
            
            // Disable SSL verification for development (Laragon issue)
            // IMPORTANT: Enable this in production!
            if (!$this->isProduction) {
                \Midtrans\Config::$curlOptions = [
                    CURLOPT_SSL_VERIFYHOST => 0,
                    CURLOPT_SSL_VERIFYPEER => 0,
                ];
            }
        }
    }

    /**
     * Create QRIS Payment
     */
    public function createQrisPayment(Order $order)
    {
        $orderId = 'ORDER-' . $order->id . '-' . time();
        
        // Use mock mode only if explicitly no credentials
        if ($this->isMockMode) {
            Log::info('MidtransService: Using MOCK mode for QRIS payment', [
                'order_id' => $order->id,
                'reason' => 'No Midtrans credentials configured'
            ]);
            return $this->createMockQrisPayment($order, $orderId);
        }

        // Real Midtrans API call
        try {
            $params = [
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $order->final_amount,
                ],
                'customer_details' => [
                    'first_name' => $order->customer->name ?? 'Customer',
                    'email' => $order->customer->user->email ?? 'customer@example.com',
                    'phone' => $order->customer->phone ?? '08123456789',
                ],
            ];

            Log::info('MidtransService: Calling Midtrans Core API for QRIS', [
                'order_id' => $order->id,
                'params' => $params
            ]);

            // Suppress PHP warnings from Midtrans SDK bug
            set_error_handler(function() {});
            $response = \Midtrans\CoreApi::charge($params);
            restore_error_handler();
            
            Log::info('MidtransService: QRIS payment created successfully', [
                'order_id' => $order->id,
                'transaction_id' => $response->transaction_id ?? null,
                'transaction_status' => $response->transaction_status ?? null,
            ]);

            // Extract QR string safely
            $qrString = null;
            if (isset($response->actions) && is_array($response->actions) && count($response->actions) > 0) {
                $qrString = $response->actions[0]->url ?? null;
            }
            
            if (!$qrString) {
                Log::warning('MidtransService: QRIS created but no QR string found in response', [
                    'order_id' => $order->id,
                    'response' => json_decode(json_encode($response), true)
                ]);
            }

            // Create Payment record
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $order->final_amount,
                'payment_method' => Payment::METHOD_QRIS,
                'gateway' => 'midtrans',
                'payment_type' => 'qris',
                'external_id' => $response->transaction_id ?? $orderId,
                'status' => 'pending',
                'payment_date' => now(),
                'notes' => 'Midtrans QRIS Payment',
                'raw_callback' => [
                    'qr_string' => $qrString,
                    'expires_at' => $response->expiry_time ?? null,
                    'transaction_id' => $response->transaction_id ?? null,
                    'order_id' => $orderId,
                    'full_response' => json_decode(json_encode($response), true),
                ]
            ]);

            return $payment;

        } catch (\Midtrans\Exceptions\ApiException $e) {
            // Midtrans API specific errors (401, 403, 400, etc)
            Log::error('MidtransService: Midtrans API Exception for QRIS', [
                'order_id' => $order->id,
                'error_message' => $e->getMessage(),
                'http_status' => $e->getHttpStatus() ?? 'unknown',
                'response_body' => $e->getResponseBody() ?? null,
                'trace' => $e->getTraceAsString()
            ]);
            
            throw new \Exception('Midtrans API Error: ' . $e->getMessage() . ' (HTTP ' . ($e->getHttpStatus() ?? 'unknown') . ')');

        } catch (\Exception $e) {
            // General errors (network, timeout, etc)
            Log::error('MidtransService: General Exception for QRIS', [
                'order_id' => $order->id,
                'error_message' => $e->getMessage(),
                'error_class' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw new \Exception('Payment Gateway Error: ' . $e->getMessage());
        }
    }

    /**
     * Create Virtual Account Payment
     */
    public function createVaPayment(Order $order, string $bankCode)
    {
        $orderId = 'ORDER-' . $order->id . '-' . time();
        
        // Use mock mode only if explicitly no credentials
        if ($this->isMockMode) {
            Log::info('MidtransService: Using MOCK mode for VA payment', [
                'order_id' => $order->id,
                'bank_code' => $bankCode,
                'reason' => 'No Midtrans credentials configured'
            ]);
            return $this->createMockVaPayment($order, $orderId, $bankCode);
        }

        // Real Midtrans API call
        try {
            $params = [
                'payment_type' => 'bank_transfer',
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $order->final_amount,
                ],
                'bank_transfer' => [
                    'bank' => strtolower($bankCode),
                ],
                'customer_details' => [
                    'first_name' => $order->customer->name ?? 'Customer',
                    'email' => $order->customer->user->email ?? 'customer@example.com',
                    'phone' => $order->customer->phone ?? '08123456789',
                ],
            ];

            Log::info('MidtransService: Calling Midtrans Core API for VA', [
                'order_id' => $order->id,
                'bank_code' => $bankCode,
                'params' => $params
            ]);

            // Suppress PHP warnings from Midtrans SDK bug
            set_error_handler(function() {});
            $response = \Midtrans\CoreApi::charge($params);
            restore_error_handler();
            
            Log::info('MidtransService: VA payment created successfully', [
                'order_id' => $order->id,
                'bank_code' => $bankCode,
                'transaction_id' => $response->transaction_id ?? null,
                'transaction_status' => $response->transaction_status ?? null,
            ]);

            // Extract VA number based on bank safely
            $vaNumber = null;
            if (isset($response->va_numbers) && is_array($response->va_numbers) && count($response->va_numbers) > 0) {
                $vaNumber = $response->va_numbers[0]->va_number ?? null;
            } elseif (isset($response->permata_va_number)) {
                $vaNumber = $response->permata_va_number;
            }

            if (!$vaNumber) {
                Log::warning('MidtransService: VA created but no VA number found in response', [
                    'order_id' => $order->id,
                    'bank_code' => $bankCode,
                    'response' => json_decode(json_encode($response), true)
                ]);
            }

            // Create Payment record
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $order->final_amount,
                'payment_method' => Payment::METHOD_VIRTUAL_ACCOUNT,
                'gateway' => 'midtrans',
                'payment_type' => 'va',
                'external_id' => $response->transaction_id ?? $orderId,
                'status' => 'pending',
                'payment_date' => now(),
                'notes' => "Virtual Account {$bankCode}",
                'raw_callback' => [
                    'bank_code' => strtoupper($bankCode),
                    'va_number' => $vaNumber,
                    'expires_at' => $response->expiry_time ?? null,
                    'transaction_id' => $response->transaction_id ?? null,
                    'order_id' => $orderId,
                    'full_response' => json_decode(json_encode($response), true),
                ]
            ]);

            return $payment;

        } catch (\Midtrans\Exceptions\ApiException $e) {
            // Midtrans API specific errors
            Log::error('MidtransService: Midtrans API Exception for VA', [
                'order_id' => $order->id,
                'bank_code' => $bankCode,
                'error_message' => $e->getMessage(),
                'http_status' => $e->getHttpStatus() ?? 'unknown',
                'response_body' => $e->getResponseBody() ?? null,
                'trace' => $e->getTraceAsString()
            ]);
            
            throw new \Exception('Midtrans API Error: ' . $e->getMessage() . ' (HTTP ' . ($e->getHttpStatus() ?? 'unknown') . ')');

        } catch (\Exception $e) {
            // General errors
            Log::error('MidtransService: General Exception for VA', [
                'order_id' => $order->id,
                'bank_code' => $bankCode,
                'error_message' => $e->getMessage(),
                'error_class' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw new \Exception('Payment Gateway Error: ' . $e->getMessage());
        }
    }

    /**
     * Create Midtrans Invoice Payment (Snap)
     */
    public function createInvoicePayment(Order $order)
    {
        $orderId = 'ORDER-' . $order->id . '-' . time();
        
        // Use mock mode only if explicitly no credentials
        if ($this->isMockMode) {
            Log::info('MidtransService: Using MOCK mode for Invoice payment', [
                'order_id' => $order->id,
                'reason' => 'No Midtrans credentials configured'
            ]);
            return $this->createMockInvoicePayment($order, $orderId);
        }

        // Real Midtrans Snap API call
        try {
            // Prepare items for Snap
            $items = [];
            foreach ($order->items as $item) {
                $items[] = [
                    'id' => $item->id,
                    'price' => (int) $item->price_per_unit,
                    'quantity' => (int) $item->quantity,
                    'name' => $item->item_name,
                ];
            }

            // Add additional charge if any
            if ($order->additional_charge > 0) {
                $items[] = [
                    'id' => 'additional',
                    'price' => (int) $order->additional_charge,
                    'quantity' => 1,
                    'name' => 'Biaya Tambahan',
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $order->final_amount,
                ],
                'item_details' => $items,
                'customer_details' => [
                    'first_name' => $order->customer->name ?? 'Customer',
                    'email' => $order->customer->user->email ?? 'customer@example.com',
                    'phone' => $order->customer->phone ?? '08123456789',
                ],
                'enabled_payments' => ['credit_card', 'bca_va', 'bni_va', 'bri_va', 'echannel', 'other_qris', 'gopay', 'shopeepay'],
            ];

            Log::info('MidtransService: Calling Midtrans Snap API for Invoice', [
                'order_id' => $order->id,
                'params' => $params
            ]);

            // Suppress PHP warnings from Midtrans SDK bug
            set_error_handler(function() {});
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            restore_error_handler();
            
            // Build redirect URL based on environment
            $baseUrl = $this->isProduction 
                ? 'https://app.midtrans.com/snap/v2/vtweb/' 
                : 'https://app.sandbox.midtrans.com/snap/v2/vtweb/';
            $redirectUrl = $baseUrl . $snapToken;
            
            Log::info('MidtransService: Invoice payment created successfully', [
                'order_id' => $order->id,
                'snap_token' => substr($snapToken, 0, 20) . '...',
                'redirect_url' => $redirectUrl,
            ]);

            // Create Payment record
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $order->final_amount,
                'payment_method' => Payment::METHOD_MIDTRANS_INVOICE,
                'gateway' => 'midtrans',
                'payment_type' => 'snap',
                'external_id' => $orderId,
                'snap_token' => $snapToken,
                'invoice_url' => $redirectUrl,
                'status' => 'pending',
                'payment_date' => now(),
                'notes' => 'Midtrans Snap Invoice',
                'raw_callback' => [
                    'order_id' => $orderId,
                    'snap_token' => $snapToken,
                    'redirect_url' => $redirectUrl,
                ]
            ]);

            return $payment;

        } catch (\Midtrans\Exceptions\ApiException $e) {
            // Midtrans API specific errors
            Log::error('MidtransService: Midtrans API Exception for Invoice', [
                'order_id' => $order->id,
                'error_message' => $e->getMessage(),
                'http_status' => $e->getHttpStatus() ?? 'unknown',
                'response_body' => $e->getResponseBody() ?? null,
                'trace' => $e->getTraceAsString()
            ]);
            
            throw new \Exception('Midtrans API Error: ' . $e->getMessage() . ' (HTTP ' . ($e->getHttpStatus() ?? 'unknown') . ')');

        } catch (\Exception $e) {
            // General errors
            Log::error('MidtransService: General Exception for Invoice', [
                'order_id' => $order->id,
                'error_message' => $e->getMessage(),
                'error_class' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw new \Exception('Payment Gateway Error: ' . $e->getMessage());
        }
    }

    /**
     * Mock QRIS Payment (Fallback)
     */
    private function createMockQrisPayment(Order $order, string $orderId)
    {
        $externalId = 'MOCK-QRIS-' . Str::random(12);
        
        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $order->final_amount,
            'payment_method' => Payment::METHOD_QRIS,
            'gateway' => 'mock_midtrans',
            'payment_type' => 'qris',
            'external_id' => $externalId,
            'status' => 'pending',
            'payment_date' => now(),
            'notes' => 'Mock QRIS Payment (Sandbox Mode)',
            'raw_callback' => [
                'qr_string' => '00020101021226660014ID.CO.QRIS.WWW011893600520000000000002030005204541153033605802ID5913LAUNDRY SYSTEM6007JAKARTA61051234562070703A0163041234',
                'expires_at' => now()->addMinutes(30)->toIso8601String(),
                'transaction_id' => $externalId,
                'order_id' => $orderId,
            ]
        ]);
        
        return $payment;
    }

    /**
     * Mock VA Payment (Fallback)
     */
    private function createMockVaPayment(Order $order, string $orderId, string $bankCode)
    {
        $externalId = 'MOCK-VA-' . strtoupper($bankCode) . '-' . Str::random(12);
        $vaNumber = '8888' . rand(1000000000, 9999999999);
        
        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $order->final_amount,
            'payment_method' => Payment::METHOD_VIRTUAL_ACCOUNT,
            'gateway' => 'mock_midtrans',
            'payment_type' => 'va',
            'external_id' => $externalId,
            'status' => 'pending',
            'payment_date' => now(),
            'notes' => "Mock Virtual Account {$bankCode} (Sandbox Mode)",
            'raw_callback' => [
                'bank_code' => strtoupper($bankCode),
                'va_number' => $vaNumber,
                'expires_at' => now()->addDay()->toIso8601String(),
                'transaction_id' => $externalId,
                'order_id' => $orderId,
            ]
        ]);
        
        return $payment;
    }

    /**
     * Mock Invoice Payment (Fallback)
     */
    private function createMockInvoicePayment(Order $order, string $orderId)
    {
        $externalId = 'MOCK-INVOICE-' . Str::random(12);
        $snapToken = 'mock_snap_' . Str::random(20);
        $invoiceUrl = route('customer.orders.show', $order) . '?mock_payment=true';
        
        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $order->final_amount,
            'payment_method' => Payment::METHOD_MIDTRANS_INVOICE,
            'gateway' => 'mock_midtrans',
            'payment_type' => 'snap',
            'external_id' => $externalId,
            'snap_token' => $snapToken,
            'invoice_url' => $invoiceUrl,
            'status' => 'pending',
            'payment_date' => now(),
            'notes' => 'Mock Midtrans Invoice (Sandbox Mode)',
            'raw_callback' => [
                'order_id' => $orderId,
                'snap_token' => $snapToken,
                'redirect_url' => $invoiceUrl,
                'mock' => true,
            ]
        ]);
        
        return $payment;
    }
}
