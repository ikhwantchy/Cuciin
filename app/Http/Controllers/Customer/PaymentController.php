<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderPaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(
        protected MidtransService $midtrans,
        protected OrderPaymentService $payments,
    ) {
    }

    public function show(Order $order)
    {
        $this->ensurePayable($order);
        $order->load('items.service', 'customer');

        return view('customer.orders.payment', compact('order'));
    }

    public function finish(Request $request)
    {
        $order = Order::where('order_number', $this->midtrans->orderNumberFrom((string) $request->order_id))->firstOrFail();
        $this->ensureOwner($order);

        return redirect()->route('customer.orders.check-payment-status', $order);
    }

    public function unfinish()
    {
        return redirect()->route('customer.orders.index')->with('warning', 'Pembayaran belum selesai.');
    }

    public function error()
    {
        return redirect()->route('customer.orders.index')->with('error', 'Pembayaran gagal. Silakan coba lagi.');
    }

    public function generateQrisPayment(Order $order)
    {
        $this->ensurePayable($order);

        return $this->startGatewayPayment($order, 'qris', 'qris', 'customer.orders.show-qris-payment',
            fn () => $this->midtrans->createQrisPayment($order));
    }

    public function generateVaPayment(Order $order, Request $request)
    {
        $this->ensurePayable($order);
        $bank = $request->validate(['bank' => 'nullable|in:' . implode(',', MidtransService::BANKS)])['bank'] ?? 'bca';

        return $this->startGatewayPayment($order, 'virtual_account', 'va_' . $bank, 'customer.orders.show-va-payment',
            fn () => $this->midtrans->createVaPayment($order, $bank));
    }

    public function selectCod(Order $order)
    {
        $this->ensurePayable($order);

        $method = $order->isDropoff() ? 'cash' : 'cod';
        $this->payments->choosePending($order, $method, ['notes' => $order->isDropoff() ? 'Bayar tunai di outlet' : 'Bayar di tempat (COD)']);
        $order->update([
            'payment_method' => $method,
            'payment_status' => 'belum_dibayar',
            'midtrans_order_id' => null,
        ]);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', $order->isDropoff() ? 'Bayar tunai di outlet dipilih.' : 'Metode pembayaran COD dipilih. Bayar saat pesanan diantar.');
    }

    public function resetPaymentMethod(Order $order)
    {
        $this->ensurePayable($order);

        $order->payments()->where('status', 'pending')->delete();
        $order->update([
            'payment_method' => null,
            'payment_status' => 'belum_dibayar',
            'midtrans_order_id' => null,
        ]);

        return redirect()->route('customer.orders.payment', $order)
            ->with('success', 'Silakan pilih metode pembayaran baru.');
    }

    public function showVaPayment(Order $order)
    {
        return $this->showPending($order, 'virtual_account', 'customer.orders.payment-va');
    }

    public function showQrisPayment(Order $order)
    {
        return $this->showPending($order, 'qris', 'customer.orders.payment-qris');
    }

    public function checkPaymentStatus(Order $order, Request $request)
    {
        $this->ensureOwner($order);

        if ($order->payment_status === 'lunas') {
            return $this->statusResponse($request, $order, 'paid', 'success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
        }

        if (empty($order->midtrans_order_id)) {
            return $this->statusResponse($request, $order, 'none', 'error', 'Belum ada transaksi. Silakan pilih metode pembayaran terlebih dahulu.');
        }

        try {
            $status = $this->midtrans->transactionStatus($order->midtrans_order_id);
        } catch (\Exception $e) {
            Log::error('Check payment status error: ' . $e->getMessage());

            return $this->statusResponse($request, $order, 'error', 'error', 'Gagal mengecek status pembayaran. Silakan coba lagi.');
        }

        if ($status === 'settlement') {
            $order->update(['midtrans_transaction_status' => $status, 'midtrans_settlement_time' => now()]);
            $this->payments->settle($order);

            return $this->statusResponse($request, $order, 'paid', 'success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
        }

        if (in_array($status, ['deny', 'expire', 'cancel', 'failure'])) {
            $order->update(['payment_status' => 'gagal', 'midtrans_transaction_status' => $status]);

            return $this->statusResponse($request, $order, 'failed', 'error', 'Pembayaran gagal atau kedaluwarsa. Silakan coba lagi.');
        }

        return $this->statusResponse($request, $order, 'pending', 'info', 'Pembayaran masih menunggu. Silakan selesaikan pembayaran Anda.');
    }

    private function startGatewayPayment(Order $order, string $method, string $orderMethod, string $route, callable $charge)
    {
        try {
            $payment = $charge();
        } catch (\Exception $e) {
            Log::error('Payment creation failed: ' . $e->getMessage());

            return redirect()->route('customer.orders.payment', $order)
                ->with('error', 'Gagal membuat pembayaran: ' . $e->getMessage());
        }

        $this->payments->choosePending($order, $method, [
            'gateway' => $payment['simulation'] ? 'simulasi' : 'midtrans',
            'external_id' => $payment['order_id'],
            'raw_callback' => $payment,
        ]);
        $order->update([
            'midtrans_order_id' => $payment['order_id'],
            'payment_status' => 'menunggu_pembayaran',
            'payment_method' => $orderMethod,
        ]);

        return redirect()->route($route, $order);
    }

    private function showPending(Order $order, string $method, string $view)
    {
        $this->ensurePayable($order);
        $payment = $order->payments()->where('status', 'pending')->where('payment_method', $method)->latest('id')->first();

        if (!$payment) {
            return redirect()->route('customer.orders.payment', $order)
                ->with('error', 'Silakan pilih metode pembayaran terlebih dahulu.');
        }

        return view($view, ['order' => $order, 'payment' => $payment->raw_callback]);
    }

    private function statusResponse(Request $request, Order $order, string $status, string $flash, string $message)
    {
        $url = route('customer.orders.show', $order);

        if ($request->expectsJson()) {
            $finished = in_array($status, ['paid', 'failed', 'none']);
            if ($finished) {
                $request->session()->flash($flash, $message);
            }

            return response()->json(['status' => $status, 'message' => $message, 'redirect' => $finished ? $url : null]);
        }

        return redirect($url)->with($flash, $message);
    }

    private function ensureOwner(Order $order): void
    {
        abort_unless($order->customer_id === auth()->user()->customer?->id, 403);
    }

    private function ensurePayable(Order $order): void
    {
        $this->ensureOwner($order);

        if (!$order->canBePaidByCustomer()) {
            $message = match (true) {
                $order->payment_status === 'lunas' => 'Order sudah dibayar.',
                $order->status === 'batal' => 'Order sudah dibatalkan.',
                $order->payment_status === 'belum_dihitung' || $order->final_amount <= 0 => 'Harga akhir belum keluar. Tunggu admin selesai mengecek pesanan Anda.',
                default => 'Pembayaran order ini sedang diproses admin.',
            };

            throw new HttpResponseException(redirect()->route('customer.orders.show', $order)->with('error', $message));
        }
    }
}
