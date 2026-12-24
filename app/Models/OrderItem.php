<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'service_id',
        'item_name',
        'material',
        'weight',
        'quantity',
        'price_per_unit',
        'total_price',
        'special_instructions',
        'status'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * What is billed: kilograms for weighed services, pairs, bags or packages otherwise.
     */
    public function getAmountLabelAttribute(): string
    {
        if (($this->service->type ?? 'kg') === 'piece') {
            return $this->quantity . ' ' . ucfirst($this->service->unit);
        }

        return $this->weight > 0 ? (float) $this->weight . ' Kg' : 'Belum dicek';
    }
}
