<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderHistory;
use Illuminate\Support\Facades\DB;

class OrderStatusService
{
    // Order Status Constants
    const STATUS_PENDING = 'pending';
    const STATUS_PICKED_UP = 'picked_up';
    const STATUS_WEIGHED = 'weighed';
    const STATUS_PAID = 'paid';
    const STATUS_PROCESSING = 'processing';
    const STATUS_READY = 'ready';
    const STATUS_DELIVERING = 'delivering';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    // Payment Status Constants
    const PAYMENT_UNPAID = 'unpaid';
    const PAYMENT_PENDING = 'pending';
    const PAYMENT_PAID = 'paid';
    const PAYMENT_FAILED = 'failed';
    const PAYMENT_REFUNDED = 'refunded';

    /**
     * Update order status with history logging
     */
    public function updateStatus(Order $order, string $newStatus, ?string $notes = null)
    {
        $oldStatus = $order->status;
        
        DB::transaction(function () use ($order, $newStatus, $oldStatus, $notes) {
            // Update order status
            $order->update(['status' => $newStatus]);
            
            // Log to history
            OrderHistory::logStatusChange(
                $order->id,
                $oldStatus,
                $newStatus,
                auth()->id(),
                $notes
            );
            
            // Update timestamps based on status
            $this->updateTimestamps($order, $newStatus);
        });

        return $order->fresh();
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Order $order, string $newPaymentStatus, ?string $notes = null)
    {
        $oldPaymentStatus = $order->payment_status;
        
        DB::transaction(function () use ($order, $newPaymentStatus, $oldPaymentStatus, $notes) {
            $order->update(['payment_status' => $newPaymentStatus]);
            
            OrderHistory::logStatusChange(
                $order->id,
                "payment:{$oldPaymentStatus}",
                "payment:{$newPaymentStatus}",
                auth()->id(),
                $notes
            );
            
            if ($newPaymentStatus === self::PAYMENT_PAID) {
                $order->update(['paid_at' => now()]);
            }
        });

        return $order->fresh();
    }

    /**
     * Update timestamps based on status
     */
    private function updateTimestamps(Order $order, string $status)
    {
        switch ($status) {
            case self::STATUS_WEIGHED:
                $order->update(['weighed_at' => now()]);
                break;
            case self::STATUS_COMPLETED:
                $order->update(['completed_at' => now()]);
                break;
        }
    }

    /**
     * Get all available statuses
     */
    public static function getAllStatuses()
    {
        return [
            self::STATUS_PENDING => 'Menunggu Penjemputan',
            self::STATUS_PICKED_UP => 'Sudah Dijemput',
            self::STATUS_WEIGHED => 'Sudah Ditimbang',
            self::STATUS_PAID => 'Sudah Dibayar',
            self::STATUS_PROCESSING => 'Sedang Diproses',
            self::STATUS_READY => 'Siap Diantar/Diambil',
            self::STATUS_DELIVERING => 'Sedang Diantar',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    /**
     * Get all payment statuses
     */
    public static function getAllPaymentStatuses()
    {
        return [
            self::PAYMENT_UNPAID => 'Belum Dibayar',
            self::PAYMENT_PENDING => 'Menunggu Konfirmasi',
            self::PAYMENT_PAID => 'Sudah Dibayar',
            self::PAYMENT_FAILED => 'Gagal',
            self::PAYMENT_REFUNDED => 'Dikembalikan',
        ];
    }

    /**
     * Get status badge color
     */
    public static function getStatusBadgeColor(string $status)
    {
        return match($status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_PICKED_UP => 'info',
            self::STATUS_WEIGHED => 'primary',
            self::STATUS_PAID => 'success',
            self::STATUS_PROCESSING => 'info',
            self::STATUS_READY => 'success',
            self::STATUS_DELIVERING => 'primary',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_CANCELLED => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get payment status badge color
     */
    public static function getPaymentStatusBadgeColor(string $status)
    {
        return match($status) {
            self::PAYMENT_UNPAID => 'warning',
            self::PAYMENT_PENDING => 'info',
            self::PAYMENT_PAID => 'success',
            self::PAYMENT_FAILED => 'danger',
            self::PAYMENT_REFUNDED => 'secondary',
            default => 'secondary',
        };
    }
}
