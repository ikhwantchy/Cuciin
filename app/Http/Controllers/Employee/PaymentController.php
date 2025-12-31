<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Mark COD payment as paid (Employee confirms cash received)
     */
    public function markAsPaid(Payment $payment)
    {
        // Ensure payment is COD and pending
        if ($payment->payment_method !== 'cod') {
            return back()->with('error', 'Hanya pembayaran COD yang bisa dikonfirmasi.');
        }

        if ($payment->status !== 'pending') {
            return back()->with('info', 'Pembayaran sudah dikonfirmasi sebelumnya.');
        }

        // Update payment to paid
        $payment->update([
            'status' => 'paid',
            'paid_amount' => $payment->amount,
            'payment_date' => now(),
            'notes' => $payment->notes . ' - Dikonfirmasi oleh ' . Auth::user()->name
        ]);

        // Update order payment status
        $this->updateOrderPaymentStatus($payment->order);

        return back()->with('success', 'Pembayaran COD berhasil dikonfirmasi!');
    }

    /**
     * Update order payment status based on total paid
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
