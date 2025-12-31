<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'item_name',
        'category',
        'quantity',
        'unit',
        'unit_price',
        'min_stock',
        'max_stock',
        'status',
        'description'
    ];
}
