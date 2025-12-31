<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\CoreApi;

class MidtransQrisService
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Generate QRIS for offline payment
     * 
     * @param \App\Models\Order $order
     * @return array
     */
    public function generateQris($order)
    {
        $params = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id' => $order->order_number . '-' . time(),
                'gross_amount' => (int) $order->final_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer->name ?? 'Customer',
                'email' => $order->customer->email ?? 'customer@laundry.com',
                'phone' => $order->customer->phone ?? '08123456789',
            ],
            'item_details' => $this->getItemDetails($order),
        ];

        try {
            $charge = CoreApi::charge($params);
            
            return [
                'success' => true,
                'qr_string' => $charge->qr_string ?? null,
                'transaction_id' => $charge->transaction_id ?? null,
                'transaction_status' => $charge->transaction_status ?? null,
                'actions' => $charge->actions ?? [],
                'data' => $charge,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get item details for Midtrans
     * 
     * @param \App\Models\Order $order
     * @return array
     */
    private function getItemDetails($order)
    {
        $items = [];

        // Add order items
        foreach ($order->items as $item) {
            $items[] = [
                'id' => 'item-' . $item->id,
                'price' => (int) ($item->total_price ?? ($item->price * $item->quantity)),
                'quantity' => 1, // Use quantity 1 with total price
                'name' => $item->service->name ?? 'Layanan Laundry',
            ];
        }

        // Add fees if any
        if ($order->admin_fee > 0) {
            $items[] = [
                'id' => 'admin-fee',
                'price' => (int) $order->admin_fee,
                'quantity' => 1,
                'name' => 'Biaya Admin',
            ];
        }

        if ($order->delivery_fee > 0) {
            $items[] = [
                'id' => 'delivery-fee',
                'price' => (int) $order->delivery_fee,
                'quantity' => 1,
                'name' => 'Biaya Antar',
            ];
        }

        if ($order->discount > 0) {
            $items[] = [
                'id' => 'discount',
                'price' => -(int) $order->discount,
                'quantity' => 1,
                'name' => 'Diskon',
            ];
        }

        return $items;
    }

    /**
     * Check transaction status
     * 
     * @param string $orderId
     * @return array
     */
    public function checkStatus($orderId)
    {
        try {
            $status = CoreApi::status($orderId);
            
            return [
                'success' => true,
                'transaction_status' => $status->transaction_status ?? null,
                'payment_type' => $status->payment_type ?? null,
                'transaction_id' => $status->transaction_id ?? null,
                'data' => $status,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
