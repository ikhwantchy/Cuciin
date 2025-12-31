<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransCallbackController extends Controller
{
    protected $midtrans;
    protected $statusService;

    public function __construct(MidtransService $midtrans, OrderStatusService $statusService)
    {
        $this->midtrans = $midtrans;
        $this->statusService = $statusService;
    }

    public function handle(Request $request)
    {
        try {
            $notification = $request->all();
            
            Log::info('Midtrans notification received', $notification);
            
            $orderId = $notification['order_id'];
            $transactionStatus = $notification['transaction_status'];
            $fraudStatus = $notification['fraud_status'] ?? null;
            
            $order = Order::where('order_number', $orderId)->firstOrFail();

            // Update order with Midtrans data
            $order->update([
                'midtrans_transaction_id' => $notification['transaction_id'] ?? null,
                'midtrans_payment_type' => $notification['payment_type'] ?? null,
                'midtrans_transaction_status' => $transactionStatus,
                'midtrans_transaction_time' => $notification['transaction_time'] ?? now(),
                'midtrans_fraud_status' => $fraudStatus,
            ]);

            // Handle transaction status
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $this->markAsPaid($order);
                }
            } elseif ($transactionStatus == 'settlement') {
                $this->markAsPaid($order);
                $order->update(['midtrans_settlement_time' => now()]);
            } elseif ($transactionStatus == 'pending') {
                $order->update([
                    'payment_status' => 'belum_dibayar',
                ]);
                Log::info('Payment pending for order: ' . $orderId);
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $order->update([
                    'payment_status' => 'ditolak',
                ]);
                Log::warning('Payment failed for order: ' . $orderId . ', reason: ' . $transactionStatus);
            }

            Log::info('Midtrans notification processed successfully', ['order_id' => $orderId, 'status' => $transactionStatus]);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Midtrans callback error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    private function markAsPaid(Order $order)
    {
        // Update payment status to lunas (paid)
        $order->update([
            'payment_status' => 'lunas',
            'paid_at' => now(),
            'status' => 'dalam_proses', // Move to processing after payment
        ]);

        // Log history if OrderHistory exists
        if (class_exists(\App\Models\OrderHistory::class)) {
            \App\Models\OrderHistory::logStatusChange(
                $order->id,
                'menunggu_pembayaran',
                'dalam_proses',
                null, // System update
                'Pembayaran berhasil via Midtrans - ' . $order->midtrans_payment_type
            );
        }

        Log::info('Order marked as paid', ['order_id' => $order->order_number, 'payment_type' => $order->midtrans_payment_type]);
    }
}
