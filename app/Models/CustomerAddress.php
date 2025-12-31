<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'label',
        'recipient_name',
        'phone',
        'address',
        'district',
        'city',
        'province',
        'postal_code',
        'latitude',
        'longitude',
        'notes',
        'detail_location',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Get the customer that owns the address
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get icon based on label
     */
    public function getIconAttribute()
    {
        $icons = [
            'Rumah' => 'fa-home',
            'Kantor' => 'fa-briefcase',
            'Kost' => 'fa-building',
            'Apartemen' => 'fa-building',
            'Lainnya' => 'fa-map-marker-alt',
        ];

        return $icons[$this->label] ?? 'fa-map-marker-alt';
    }

    /**
     * Get color based on label
     */
    public function getColorAttribute()
    {
        $colors = [
            'Rumah' => '#005ceb',
            'Kantor' => '#0047b3',
            'Kost' => '#0284c7',
            'Apartemen' => '#7c3aed',
            'Lainnya' => '#757575',
        ];

        return $colors[$this->label] ?? '#757575';
    }

    /**
     * Get full address string
     */
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address,
            $this->district,
            $this->city,
            $this->province,
            $this->postal_code,
        ]);

        return implode(', ', $parts);
    }
}
