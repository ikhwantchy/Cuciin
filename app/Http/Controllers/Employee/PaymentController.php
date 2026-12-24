<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\OrderPaymentService;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Mark COD payment as paid (Employee confirms cash received)
     */
    public function markAsPaid(Payment $payment, OrderPaymentService $payments)
    {
        $order = $payment->order;
        abort_unless($order && $order->employee_id === Auth::user()->employee?->id, 403);

        if ($payment->payment_method !== 'cod') {
            return back()->with('error', 'Hanya pembayaran COD yang bisa dikonfirmasi.');
        }

        if ($payment->status !== 'pending') {
            return back()->with('info', 'Pembayaran sudah dikonfirmasi sebelumnya.');
        }

        if (!in_array($order->status, ['dalam_pengantaran', 'selesai'])) {
            return back()->with('error', 'COD baru bisa dikonfirmasi saat pesanan diantar.');
        }

        $payments->settle($order, 'cod', 'COD dikonfirmasi oleh ' . Auth::user()->name);

        return back()->with('success', 'Pembayaran COD berhasil dikonfirmasi!');
    }
}
