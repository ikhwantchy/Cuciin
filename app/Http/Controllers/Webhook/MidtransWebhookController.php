<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Get notification data
        $notification = $request->all();
        
        Log::info('Midtrans Webhook Received', $notification);

        // Verify signature
        if (!$this->verifySignature($notification)) {
            Log::warning('Invalid Midtrans signature');
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transactionStatus = $notification['transaction_status'] ?? null;
        $fraudStatus = $notification['fraud_status'] ?? null;
        $orderId = $notification['order_id'] ?? null;

        if (!$orderId) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        // Find payment by external_id (transaction_id from Midtrans)
        $payment = Payment::where('external_id', $notification['transaction_id'] ?? $orderId)
            ->orWhereRaw("JSON_EXTRACT(raw_callback, '$.order_id') = ?", [$orderId])
            ->first();

        if (!$payment) {
            Log::warning('Payment not found for order_id: ' . $orderId);
            return response()->json(['message' => 'Payment not found'], 404);
        }

        // Update payment based on transaction status
        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'accept') {
                $this->updatePaymentStatus($payment, 'paid', $notification);
            }
        } elseif ($transactionStatus == 'settlement') {
            $this->updatePaymentStatus($payment, 'paid', $notification);
        } elseif ($transactionStatus == 'pending') {
            $this->updatePaymentStatus($payment, 'pending', $notification);
        } elseif ($transactionStatus == 'deny' || $transactionStatus == 'cancel' || $transactionStatus == 'expire') {
            $this->updatePaymentStatus($payment, 'expired', $notification);
        }

        return response()->json(['message' => 'Webhook processed successfully']);
    }

    /**
     * Verify Midtrans signature
     */
    private function verifySignature(array $notification)
    {
        $serverKey = config('midtrans.server_key');
        
        // Skip verification in mock mode
        if (empty($serverKey)) {
            return true;
        }

        $orderId = $notification['order_id'] ?? '';
        $statusCode = $notification['status_code'] ?? '';
        $grossAmount = $notification['gross_amount'] ?? '';
        
        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        
        return $signatureKey === ($notification['signature_key'] ?? '');
    }

    /**
     * Update payment status and order payment status
     */
    private function updatePaymentStatus(Payment $payment, string $status, array $notification)
    {
        $updateData = [
            'status' => $status,
            'raw_callback' => array_merge($payment->raw_callback ?? [], $notification)
        ];

        if ($status === 'paid') {
            $updateData['paid_amount'] = $payment->amount;
            $updateData['payment_date'] = now();
        }

        $payment->update($updateData);

        // Update Order Payment Status
        $this->updateOrderPaymentStatus($payment->order);
    }

    /**
     * Update order payment status based on total payments
     */
    private function updateOrderPaymentStatus(Order $order)
    {
        $totalPaid = $order->payments()->where('status', 'paid')->sum('amount');
        $finalAmount = $order->final_amount;

        if ($totalPaid >= $finalAmount) {
            $order->payment_status = 'lunas';
        } elseif ($totalPaid > 0) {
            $order->payment_status = 'bayar_sebagian';
        } else {
            $order->payment_status = 'belum_dibayar';
        }

        $order->save();
    }
}
