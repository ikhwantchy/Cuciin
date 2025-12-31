<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_id',
        'address_id',
        'employee_id',
        'payment_method_id',
        'order_date',
        'pickup_date',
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
        $labels = [
            'diterima' => 'Diterima',
            'dalam_pengerjaan' => 'Dalam Pengerjaan',
            'siap_diambil_diantar' => 'Siap Diambil/Diantar',
            'dalam_pengantaran' => 'Dalam Pengantaran',
            'selesai' => 'Selesai',
            'batal' => 'Dibatalkan',
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'diterima' => 'info',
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
