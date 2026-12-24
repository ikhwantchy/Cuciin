<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    const STATUSES = [
        'diterima' => 'Diterima',
        'dijemput' => 'Dijemput',
        'dicek' => 'Dicek',
        'dalam_pengerjaan' => 'Dikerjakan',
        'siap_diambil_diantar' => 'Siap Diambil/Diantar',
        'dalam_pengantaran' => 'Diantar',
        'selesai' => 'Selesai',
        'batal' => 'Dibatalkan',
    ];

    const PROCESSING_STATUSES = ['dijemput', 'dicek', 'dalam_pengerjaan', 'siap_diambil_diantar', 'dalam_pengantaran'];

    const ACTIVE_STATUSES = ['diterima', ...self::PROCESSING_STATUSES];

    // Work only starts once the customer can see the final price.
    const UNPRICED_STATUSES = ['diterima', 'dijemput', 'dicek', 'batal'];

    const PAYMENT_STATUSES = [
        'belum_dihitung' => 'Belum Dihitung',
        'belum_dibayar' => 'Belum Dibayar',
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'bayar_sebagian' => 'Bayar Sebagian',
        'lunas' => 'Lunas',
        'ditolak' => 'Ditolak',
        'gagal' => 'Gagal',
        'dibatalkan' => 'Dibatalkan',
    ];

    const UNPAID_STATUSES = ['belum_dibayar', 'menunggu_pembayaran', 'menunggu_verifikasi', 'bayar_sebagian', 'ditolak', 'gagal'];

    protected $fillable = [
        'order_number',
        'customer_id',
        'placed_online',
        'handover',
        'address_id',
        'employee_id',
        'payment_method_id',
        'payment_method',
        'order_date',
        'pickup_date',
        'estimated_completion',
        'delivery_date',
        'total_weight',
        'actual_weight',
        'price_per_kg',
        'subtotal',
        'total_amount',
        'additional_charge',
        'admin_fee',
        'delivery_fee',
        'discount',
        'final_amount',
        'paid_amount',
        'change_amount',
        'payment_proof_path',
        'status',
        'payment_status',
        'notes',
        'pickup_courier_id',
        'delivery_courier_id',
        'pickup_time',
        'delivery_time',
        'pickup_notes',
        'delivery_notes',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'midtrans_transaction_status',
        'midtrans_transaction_time',
        'midtrans_settlement_time',
        'midtrans_fraud_status',
        'weighed_at',
        'paid_at',
        'completed_at',
    ];

    protected $casts = ['placed_online' => 'boolean'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function address()
    {
        return $this->belongsTo(CustomerAddress::class, 'address_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Helper methods for NEW 5-status system
    public function isDiterima() { return $this->status === 'diterima'; }
    public function isDalamPengerjaan() { return $this->status === 'dalam_pengerjaan'; }
    public function isSiapDiambilDiantar() { return $this->status === 'siap_diambil_diantar'; }
    public function isDalamPengantaran() { return $this->status === 'dalam_pengantaran'; }
    public function isCompleted() { return $this->status === 'selesai'; }
    public function isCancelled() { return $this->status === 'batal'; }

    // Backward compatibility - OLD status methods (mapped to NEW)
    public function isPending() { return $this->status === 'diterima'; }
    public function isWaitingForPickup() { return $this->status === 'diterima'; }
    public function isBeingPickedUp() { return $this->status === 'diterima'; }
    public function isBeingWeighed() { return $this->status === 'dalam_pengerjaan'; }
    public function isWaitingForPayment() { return $this->status === 'dalam_pengerjaan'; }
    public function isProcessing() { return $this->status === 'dalam_pengerjaan'; }
    public function isReadyForDelivery() { return $this->status === 'siap_diambil_diantar'; }
    public function isBeingDelivered() { return $this->status === 'dalam_pengantaran'; }

    public function isUnpaid() { return $this->payment_status === 'belum_dibayar'; }
    public function isPaid() { return $this->payment_status === 'lunas'; }
    public function isPartial() { return $this->payment_status === 'bayar_sebagian'; }

    // Status label and color for display (NEW 5-status system)
    public function getStatusLabelAttribute()
    {
        return self::STATUSES[$this->status] ?? 'Unknown';
    }

    public function getPaymentStatusLabelAttribute()
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? 'Unknown';
    }

    public function getPaymentStatusColorAttribute()
    {
        return match ($this->payment_status) {
            'lunas' => 'success',
            'ditolak', 'gagal', 'dibatalkan' => 'danger',
            'menunggu_pembayaran', 'menunggu_verifikasi' => 'info',
            default => 'warning',
        };
    }

    public function getPaymentMethodLabelAttribute()
    {
        return match (true) {
            !$this->payment_method => $this->paymentMethod->name ?? 'Belum Dipilih',
            $this->payment_method === 'cash' => 'Tunai',
            $this->payment_method === 'cod' => 'COD (Bayar di Tempat)',
            str_starts_with($this->payment_method, 'va_') => 'Virtual Account ' . strtoupper(substr($this->payment_method, 3)),
            default => strtoupper($this->payment_method),
        };
    }

    public function isOnline(): bool
    {
        return $this->placed_online;
    }

    public function isDropoff(): bool
    {
        return $this->handover === 'dropoff';
    }

    public function getHandoverLabelAttribute(): string
    {
        return match ($this->handover) {
            'pickup' => 'Dijemput kurir',
            'dropoff' => 'Antar sendiri ke outlet',
            default => 'Di outlet',
        };
    }

    /** Sum of the listed prices, for orders whose final price is not set yet. */
    public function estimatedTotal(): float
    {
        return (float) $this->items->sum('total_price');
    }

    /**
     * The stages this order goes through, as status => label. Courier stages
     * are left out when no courier is involved, unless the order is in one.
     */
    public function progressSteps(): array
    {
        $steps = array_diff_key(self::STATUSES, ['batal' => '']);
        $steps['siap_diambil_diantar'] = $this->handover === 'pickup' ? 'Siap Diantar' : 'Siap Diambil';

        if ($this->handover !== 'pickup') {
            foreach (['dijemput', 'dalam_pengantaran'] as $courierStep) {
                if ($this->status !== $courierStep) {
                    unset($steps[$courierStep]);
                }
            }
        }

        return $steps;
    }

    public function canBeCancelledByCustomer(): bool
    {
        return in_array($this->status, ['diterima', 'dicek'])
            && in_array($this->payment_status, ['belum_dihitung', 'belum_dibayar']);
    }

    public function canBePaidByCustomer(): bool
    {
        return $this->status !== 'batal'
            && $this->final_amount > 0
            && in_array($this->payment_status, ['belum_dibayar', 'menunggu_pembayaran', 'ditolak', 'gagal']);
    }

    public function estimatedCompletionDate(): ?\Carbon\Carbon
    {
        if ($this->estimated_completion) {
            return \Carbon\Carbon::parse($this->estimated_completion);
        }

        $hours = $this->items->max(fn ($item) => $item->service->estimated_hours ?? 0);

        return $this->pickup_date && $hours ? \Carbon\Carbon::parse($this->pickup_date)->addHours($hours) : null;
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'diterima' => 'info',
            'dijemput' => 'info',
            'dicek' => 'warning',
            'dalam_pengerjaan' => 'primary',
            'siap_diambil_diantar' => 'success',
            'dalam_pengantaran' => 'primary',
            'selesai' => 'success',
            'batal' => 'danger',
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    // Get first payment
    public function getPaymentAttribute()
    {
        return $this->payments()->first();
    }

}
