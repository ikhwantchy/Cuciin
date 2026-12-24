<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans, OrderPaymentService $payments)
    {
        $payload = $request->all();

        if (!$midtrans->hasValidSignature($payload)) {
            Log::warning('Midtrans notification rejected: invalid signature');

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('order_number', $midtrans->orderNumberFrom($payload['order_id']))->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $status = $midtrans->effectiveStatus($payload);

        if ($status === 'settlement') {
            $order->update([
                'midtrans_order_id' => $payload['order_id'],
                'midtrans_transaction_id' => $payload['transaction_id'] ?? null,
                'midtrans_payment_type' => $payload['payment_type'] ?? null,
                'midtrans_transaction_status' => $status,
                'midtrans_settlement_time' => now(),
            ]);
            $payments->settle($order, null, 'Midtrans ' . $payload['order_id']);
        } elseif ($payload['order_id'] === $order->midtrans_order_id && $order->payment_status !== 'lunas') {
            // Older attempts may still expire after the customer switched
            // methods, so only the current attempt may change the order.
            $order->update(['midtrans_transaction_status' => $status]);

            if (in_array($status, ['deny', 'expire', 'cancel', 'failure'])) {
                $order->update(['payment_status' => 'gagal']);
            }
        }

        return response()->json(['message' => 'OK']);
    }
}
