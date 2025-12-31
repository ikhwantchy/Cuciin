<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    /**
     * Handle Midtrans payment notification webhook
     */
    public function handle(Request $request)
    {
        try {
            // Get notification data from Midtrans
            $notification = $request->all();
            
            // Log notification for debugging
            Log::info('Midtrans Notification Received:', $notification);
            
            // Verify signature (optional but recommended for security)
            $serverKey = config('midtrans.server_key');
            $signatureKey = hash('sha512', 
                $notification['order_id'] . 
                $notification['status_code'] . 
                $notification['gross_amount'] . 
                $serverKey
            );
            
            if ($notification['signature_key'] !== $signatureKey) {
                Log::warning('Invalid Midtrans signature');
                return response()->json(['message' => 'Invalid signature'], 403);
            }
            
            // Get order record by order_number
            $order = Order::where('order_number', $notification['order_id'])->first();
            
            if (!$order) {
                Log::warning('Order not found:', ['order_id' => $notification['order_id']]);
                return response()->json(['message' => 'Order not found'], 404);
            }
            
            // Get transaction status
            $transactionStatus = $notification['transaction_status'];
            $fraudStatus = $notification['fraud_status'] ?? null;
            
            // Update payment status based on Midtrans response
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    // Payment success via credit card
                    $this->updateOrderPaymentStatus($order, 'lunas', $notification);
                }
            } elseif ($transactionStatus == 'settlement') {
                // Payment success
                $this->updateOrderPaymentStatus($order, 'lunas', $notification);
            } elseif ($transactionStatus == 'pending') {
                // Payment pending
                $this->updateOrderPaymentStatus($order, 'menunggu_pembayaran', $notification);
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                // Payment failed/cancelled
                $this->updateOrderPaymentStatus($order, 'gagal', $notification);
            }
            
            return response()->json(['message' => 'Notification processed successfully']);
            
        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json(['message' => 'Internal server error'], 500);
        }
    }
    
    /**
     * Update order payment status
     */
    private function updateOrderPaymentStatus(Order $order, string $paymentStatus, array $notification)
    {
        $updateData = [
            'payment_status' => $paymentStatus,
        ];

        // If payment is successful, update order status
        if ($paymentStatus === 'lunas') {
            $updateData['paid_at'] = now();
            
            // Update order status based on current status
            if (in_array($order->status, ['menunggu_pembayaran', 'sedang_ditimbang'])) {
                $updateData['status'] = 'sedang_dikerjakan';
            }
        }

        $order->update($updateData);
        
        Log::info('Order payment status updated:', [
            'order_id' => $order->id,
            'order_number' => $notification['order_id'],
            'payment_status' => $paymentStatus,
            'transaction_status' => $notification['transaction_status']
        ]);
    }
}
