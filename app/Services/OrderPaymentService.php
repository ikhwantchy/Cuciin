<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Validation\ValidationException;

/**
 * Single place for the rules that keep orders.payment_status and the
 * payments table in step.
 */
class OrderPaymentService
{
    /**
     * Remember the method a customer picked. An order has at most one pending
     * payment, so picking another method replaces the earlier choice.
     */
    public function choosePending(Order $order, string $method, array $attributes = []): Payment
    {
        $pending = $order->payments()->where('status', 'pending')->latest('id')->get();
        $payment = $pending->shift() ?? new Payment(['order_id' => $order->id]);
        $pending->each->delete();

        $payment->fill(array_merge([
            'gateway' => null,
            'payment_type' => null,
            'external_id' => null,
            'raw_callback' => null,
            'notes' => null,
        ], $attributes, [
            'amount' => $this->outstanding($order),
            'paid_amount' => 0,
            'remaining_amount' => $this->outstanding($order),
            'payment_method' => $method,
            'status' => 'pending',
            'payment_date' => now(),
        ]))->save();

        return $payment;
    }

    /**
     * Record that the rest of the bill was received. Safe to call twice.
     */
    public function settle(Order $order, ?string $method = null, ?string $note = null): void
    {
        $due = $this->outstanding($order);
        $pending = $order->payments()->where('status', 'pending')->latest('id')->first();

        if ($due > 0) {
            $payment = $pending ?? new Payment(['order_id' => $order->id]);
            $payment->fill([
                'amount' => $due,
                'paid_amount' => $due,
                'remaining_amount' => 0,
                'payment_method' => $method ?? $payment->payment_method ?? $order->payment_method ?? 'cash',
                'status' => 'paid',
                'payment_date' => now(),
                'notes' => $note ?? $payment->notes,
            ])->save();
        }

        $order->payments()->where('status', 'pending')->delete();
        $order->update([
            'payment_status' => 'lunas',
            'paid_at' => $order->paid_at ?? now(),
        ]);
    }

    /**
     * Derive the payment status from the payments that were really received.
     */
    public function refreshStatus(Order $order): void
    {
        $paid = $this->paidTotal($order);

        $order->update([
            'payment_status' => match (true) {
                $order->final_amount > 0 && $paid >= $order->final_amount => 'lunas',
                $paid > 0 => 'bayar_sebagian',
                $order->final_amount > 0 => 'belum_dibayar',
                default => 'belum_dihitung',
            },
            'paid_at' => $order->final_amount > 0 && $paid >= $order->final_amount ? ($order->paid_at ?? now()) : null,
        ]);

        $this->syncPending($order);
    }

    /**
     * Apply what an admin submitted. $input may hold status, payment_status,
     * payment_method and paid_amount; a missing key leaves that value alone.
     */
    public function applyAdminInput(Order $order, array $input): void
    {
        $firstPricing = $order->payment_status === 'belum_dihitung' && $order->final_amount > 0;
        $status = $input['status'] ?? $order->status;
        $paymentStatus = $input['payment_status'] ?? $order->payment_status;

        if ($firstPricing) {
            $status = in_array($status, ['diterima', 'dijemput']) ? 'dicek' : $status;
            $paymentStatus = $paymentStatus === 'belum_dihitung' ? 'belum_dibayar' : $paymentStatus;
        }

        if ($paymentStatus === 'lunas' && $order->final_amount <= 0) {
            throw ValidationException::withMessages([
                'payment_status' => 'Harga belum dikonfirmasi, jadi order belum bisa dilunasi.',
            ]);
        }

        if ($order->final_amount <= 0 && $status !== $order->status && !in_array($status, Order::UNPRICED_STATUSES)) {
            throw ValidationException::withMessages([
                'status' => 'Konfirmasi harga dulu sebelum order masuk tahap ' . Order::STATUSES[$status] . '.',
            ]);
        }

        $changes = [];

        if (array_key_exists('payment_method', $input)) {
            $method = $input['payment_method'];
            $changes['payment_method'] = $method;
            $changes['paid_amount'] = null;
            $changes['change_amount'] = null;

            if ($method === 'cash' && ($input['paid_amount'] ?? null) !== null) {
                $received = (float) $input['paid_amount'];

                if ($received < $order->final_amount) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Nominal dibayar kurang dari total tagihan.',
                    ]);
                }

                $changes['paid_amount'] = $received;
                $changes['change_amount'] = $received - $order->final_amount;

                // Entering the cash received settles the bill, unless the admin
                // deliberately changed the payment status in the same save.
                if ($paymentStatus === $order->payment_status || $paymentStatus === 'belum_dibayar' && $firstPricing) {
                    $paymentStatus = 'lunas';
                }
            }
        }

        // The bill grew after it was paid: the difference is still owed.
        if ($order->payment_status === 'lunas' && $paymentStatus === 'lunas' && !isset($input['payment_status'])
            && ($changes['paid_amount'] ?? null) === null
            && $this->paidTotal($order) > 0 && $this->outstanding($order) > 0) {
            $paymentStatus = 'bayar_sebagian';
        }

        if ($paymentStatus !== 'lunas' && array_key_exists('paid_amount', $changes)) {
            $changes['paid_amount'] = null;
            $changes['change_amount'] = null;
        }

        if ($status === 'batal' && $paymentStatus !== 'lunas') {
            $paymentStatus = 'dibatalkan';
        }

        $wasPaid = $order->payment_status === 'lunas';

        $order->update($changes + [
            'status' => $status,
            'payment_status' => $paymentStatus,
            'weighed_at' => $order->final_amount > 0 ? ($order->weighed_at ?? now()) : null,
            'completed_at' => $status === 'selesai' ? ($order->completed_at ?? now()) : null,
        ]);

        if ($paymentStatus === 'lunas') {
            $this->settle($order, $changes['payment_method'] ?? null);

            return;
        }

        $order->update(['paid_at' => null]);

        if ($wasPaid && $paymentStatus !== 'bayar_sebagian') {
            // Payment was reopened by the admin: keep the rows as a trail, but
            // stop counting them as money received.
            $order->payments()->where('status', 'paid')->update(['status' => 'cancelled', 'paid_amount' => 0]);
        }

        $this->syncPending($order);
    }

    /**
     * A pending payment always asks for exactly what is still owed.
     */
    private function syncPending(Order $order): void
    {
        $pending = $order->payments()->where('status', 'pending');
        $due = $order->status === 'batal' ? 0 : $this->outstanding($order);

        $due > 0 ? $pending->update(['amount' => $due, 'remaining_amount' => $due]) : $pending->delete();
    }

    public function outstanding(Order $order): float
    {
        return max(0, (float) $order->final_amount - $this->paidTotal($order));
    }

    private function paidTotal(Order $order): float
    {
        return (float) $order->payments()->where('status', 'paid')->sum('amount');
    }
}
