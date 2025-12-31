<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [
        'name',
        'type',
        'provider',
        'account_number',
        'account_name',
        'logo_path',
        'instructions',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope untuk payment methods yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk ordering berdasarkan sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('name', 'asc');
    }

    /**
     * Get formatted type name
     */
    public function getTypeNameAttribute()
    {
        $types = [
            'transfer' => 'Transfer Bank',
            'qris' => 'QRIS',
            'va' => 'Virtual Account',
            'ewallet' => 'E-Wallet',
            'cash' => 'Cash/Tunai'
        ];

        return $types[$this->type] ?? $this->type;
    }

    /**
     * Get logo URL
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo_path) {
            return asset('storage/' . $this->logo_path);
        }
        
        // Default icons based on type
        $defaultIcons = [
            'transfer' => 'fa-building-columns',
            'qris' => 'fa-qrcode',
            'va' => 'fa-credit-card',
            'ewallet' => 'fa-wallet',
            'cash' => 'fa-money-bill'
        ];

        return $defaultIcons[$this->type] ?? 'fa-money-bill';
    }
}
