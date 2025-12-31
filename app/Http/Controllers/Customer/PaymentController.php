<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $midtrans;
    protected $statusService;

    public function __construct(MidtransService $midtrans, OrderStatusService $statusService)
    {
        $this->midtrans = $midtrans;
        $this->statusService = $statusService;
    }

    public function show(Order $order)
    {
        // Check if order belongs to current customer
        if ($order->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        // Check if order can be paid
        if ($order->payment_status == 'lunas') {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Order sudah dibayar.');
        }

        // Check if payment amount is calculated
        if ($order->payment_status == 'belum_dihitung' || $order->final_amount <= 0) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Order belum ditimbang. Silakan tunggu admin menimbang pakaian Anda.');
        }

        // Load order relationships
        $order->load('items.service', 'customer');

        // Show payment method selection page
        return view('customer.orders.payment', compact('order'));
    }

    public function finish(Request $request)
    {
        $orderId = $request->order_id;
        $order = Order::where('order_number', $orderId)->firstOrFail();

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
    }

    public function unfinish(Request $request)
    {
        return redirect()->route('customer.orders.index')
            ->with('warning', 'Pembayaran belum selesai.');
    }

    public function error(Request $request)
    {
        return redirect()->route('customer.orders.index')
            ->with('error', 'Pembayaran gagal. Silakan coba lagi.');
    }

    /**
     * Generate QRIS Payment
     */
    public function generateQrisPayment(Order $order)
    {
        // Check if order belongs to current customer
        if ($order->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        try {
            // Generate unique midtrans order ID to avoid 406 duplicate error
            $midtransOrderId = $order->order_number . '-' . time();
            
            $response = $this->midtrans->createQrisPayment($order, $midtransOrderId);
            
            // Save transaction info
            $order->update([
                'midtrans_order_id' => $midtransOrderId,
                'payment_status' => 'menunggu_pembayaran',
                'payment_method' => 'qris',
            ]);
            
            // Refresh order to get updated values
            $order->refresh();

            // Save response to session to avoid POST refresh error
            session(['qris_payment_response' => $response]);

            return redirect()->route('customer.orders.show-qris-payment', $order);
            
        } catch (\Exception $e) {
            \Log::error('QRIS payment creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal membuat pembayaran QRIS: ' . $e->getMessage());
        }
    }

    /**
     * Generate VA Payment
     */
    public function generateVaPayment(Order $order, Request $request)
    {
        // Check if order belongs to current customer
        if ($order->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        $bank = $request->input('bank', 'bca'); // Default BCA

        try {
            // Generate unique midtrans order ID to avoid 406 duplicate error
            $midtransOrderId = $order->order_number . '-' . time();
            
            \Log::info('Generating VA payment', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'midtrans_order_id' => $midtransOrderId,
                'bank' => $bank
            ]);
            
            $response = $this->midtrans->createVaPayment($order, $bank, $midtransOrderId);
            
            \Log::info('VA payment response received', [
                'order_id' => $order->id,
                'response_status' => $response->transaction_status ?? 'unknown'
            ]);
            
            // Save transaction info
            $order->update([
                'midtrans_order_id' => $midtransOrderId,
                'payment_status' => 'menunggu_pembayaran',
                'payment_method' => 'va_' . $bank,
            ]);
            
            // Refresh order to get updated values
            $order->refresh();
            
            \Log::info('Order updated with midtrans_order_id', [
                'order_id' => $order->id,
                'midtrans_order_id' => $order->midtrans_order_id
            ]);

            // Save response to session to avoid POST refresh error
            session([
                'va_payment_response' => $response,
                'va_bank' => $bank
            ]);

            return redirect()->route('customer.orders.show-va-payment', $order);
            
        } catch (\Exception $e) {
            \Log::error('VA payment creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal membuat pembayaran VA: ' . $e->getMessage());
        }
    }

    /**
     * Generate Invoice
     */
    public function generateInvoice(Order $order)
    {
        // Redirect to invoice page
        return redirect()->route('customer.orders.invoice', $order);
    }

    /**
     * Select COD Payment
     */
    public function selectCod(Order $order)
    {
        // Check if order belongs to current customer
        if ($order->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }
        
        // Update order to COD payment
        $order->update([
            'payment_method' => 'cod',
            'payment_status' => 'belum_dibayar',
        ]);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Metode pembayaran COD dipilih. Bayar saat pesanan diantar.');
    }

    /**
     * Reset payment method to allow user to select new one
     */
    public function resetPaymentMethod(Order $order)
    {
        // Check if order belongs to current customer
        if ($order->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        // Clear midtrans order ID to allow new payment method selection
        $order->update([
            'midtrans_order_id' => null,
        ]);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Silakan pilih metode pembayaran baru.');
    }

    /**
     * Show VA payment page (GET request to avoid POST refresh error)
     */
    public function showVaPayment(Order $order)
    {
        // Check if order belongs to current customer
        if ($order->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        $response = session('va_payment_response');
        $bank = session('va_bank', 'bca');

        if (!$response) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Session expired. Silakan generate VA lagi.');
        }

        return view('customer.orders.payment-va', compact('order', 'response', 'bank'));
    }

    /**
     * Show QRIS payment page (GET request to avoid POST refresh error)
     */
    public function showQrisPayment(Order $order)
    {
        // Check if order belongs to current customer
        if ($order->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        $response = session('qris_payment_response');

        if (!$response) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Session expired. Silakan generate QRIS lagi.');
        }

        return view('customer.orders.payment-qris', compact('order', 'response'));
    }

    /**
     * Check payment status from Midtrans
     */
    public function checkPaymentStatus(Order $order, Request $request)
    {
        // Check if order belongs to current customer
        if ($order->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        // Check if midtrans_order_id exists
        if (empty($order->midtrans_order_id)) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Belum ada transaksi pembayaran']);
            }
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Belum ada transaksi pembayaran. Silakan pilih metode pembayaran terlebih dahulu.');
        }

        try {
            // Get transaction status from Midtrans using midtrans_order_id
            $status = $this->midtrans->getTransactionStatus($order->midtrans_order_id);
            
            // Update order based on transaction status
            $transactionStatus = $status->transaction_status;
            $fraudStatus = $status->fraud_status ?? null;
            
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $order->update([
                        'payment_status' => 'lunas',
                        'status' => 'dalam_pengerjaan',
                    ]);
                    return redirect()->route('customer.orders.show', $order)
                        ->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
                }
            } elseif ($transactionStatus == 'settlement') {
                $order->update([
                    'payment_status' => 'lunas',
                    'status' => 'dalam_pengerjaan',
                ]);
                return redirect()->route('customer.orders.show', $order)
                    ->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
            } elseif ($transactionStatus == 'pending') {
                if ($request->expectsJson()) {
                    return response()->json(['status' => 'pending', 'message' => 'Pembayaran masih menunggu']);
                }
                return redirect()->route('customer.orders.show', $order)
                    ->with('info', 'Pembayaran masih menunggu. Silakan selesaikan pembayaran Anda.');
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $order->update([
                    'payment_status' => 'gagal',
                ]);
                return redirect()->route('customer.orders.show', $order)
                    ->with('error', 'Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
            }
            
            if ($request->expectsJson()) {
                return response()->json(['status' => $transactionStatus]);
            }
            
            return redirect()->route('customer.orders.show', $order)
                ->with('info', 'Status pembayaran: ' . ucfirst($transactionStatus));
                
        } catch (\Exception $e) {
            \Log::error('Check payment status error: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Gagal mengecek status pembayaran']);
            }
            
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Gagal mengecek status pembayaran. Silakan coba lagi.');
        }
    }
}
