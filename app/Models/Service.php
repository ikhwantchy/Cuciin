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
        'status'
    ];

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
        return $this->type === 'piece' ? 'pcs' : 'kg';
    }


    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
