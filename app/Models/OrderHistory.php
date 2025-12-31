<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderHistory extends Model
{
    use HasFactory;

    protected $table = 'order_history';
    
    public $timestamps = true; // Only created_at

    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'order_id',
        'status_from',
        'status_to',
        'changed_by',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    // Helper method to create history
    public static function logStatusChange($orderId, $from, $to, $userId = null, $notes = null)
    {
        return self::create([
            'order_id' => $orderId,
            'status_from' => $from,
            'status_to' => $to,
            'changed_by' => $userId ?? auth()->id(),
            'notes' => $notes,
        ]);
    }
}
