<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Order;

class PaymentAttempt extends Model
{
    protected $fillable = [
        'order_id',
        'gateway',
        'session_id',
        'transaction_id',
        'amount',
        'status',
        'payment_url',
        'expires_at',
        'metadata',
    ];

    protected function casts(): array {
        return [
            'amount'        => 'decimal:2',
            'expires_at'    => 'datetime',
            'metadata'      => 'array',
        ];
    }
    
    public function order(): BelongsTo {
        return $this->belongsTo(Order::class);
    }
}
