<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price_per_kg',
        'price_per_piece',
        'type',
        'estimated_time',
        'estimated_unit',
        'estimated_hours',
        'status',
        'category',
        'price_from',
        'estimate_label',
        'sort_order',
    ];

    protected $casts = ['price_from' => 'boolean'];

    public function scopeOrderable($query)
    {
        return $query->where('status', 'active')->orderBy('sort_order')->orderBy('name');
    }

    /**
     * The final price is only known once an admin has seen the item.
     */
    public function needsPriceCheck(): bool
    {
        return $this->price_from || $this->type !== 'piece';
    }

    public function getEstimateAttribute(): string
    {
        return $this->estimate_label ?: $this->estimated_time . ($this->estimated_unit === 'days' ? ' hari' : ' jam');
    }

    /**
     * Get price based on service type
     */
    public function getPriceAttribute()
    {
        return $this->type === 'piece' ? $this->price_per_piece : $this->price_per_kg;
    }

    /**
     * Get unit based on service type
     */
    public function getUnitAttribute()
    {
        return match (true) {
            $this->type !== 'piece' => 'kg',
            $this->category === 'Paket' => 'paket',
            $this->category === 'Tas' => 'tas',
            $this->category !== null => 'pasang',
            default => 'pcs',
        };
    }


    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
