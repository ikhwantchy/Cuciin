<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Payment extends Model
{
    // Payment Method Constants
    const METHOD_CASH = 'cash';
    const METHOD_TRANSFER = 'transfer';
    const METHOD_VIRTUAL_ACCOUNT = 'virtual_account';
    const METHOD_QRIS = 'qris';
    const METHOD_MIDTRANS_INVOICE = 'midtrans_invoice';
    const METHOD_COD = 'cod'; // Cash on Delivery
    
    protected $fillable = [
        'order_id',
        'amount',
        'paid_amount',
        'remaining_amount',
        'payment_method',
        'gateway',
        'payment_type',
        'external_id',
        'proof_path',
        'invoice_url',
        'snap_token',
        'raw_callback',
        'status',
        'transaction_id',
        'notes',
        'payment_date'
    ];

    protected $casts = [
        'raw_callback' => 'array',
        'payment_date' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
