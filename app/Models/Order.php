<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number', 'user_id', 'receiver_name', 'receiver_phone',
        'shipping_address', 'subtotal', 'discount', 'shipping_cost', 'total',
        'coupon_id', 'status', 'payment_method', 'payment_ref', 'note', 'paid_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:0',
        'discount' => 'decimal:0',
        'shipping_cost' => 'decimal:0',
        'total' => 'decimal:0',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    // وضعیت‌های فارسی برای نمایش
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'در انتظار پرداخت',
            'paid' => 'پرداخت شده',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل شده',
            'cancelled' => 'لغو شده',
            'refunded' => 'برگشت داده شده',
            default => $this->status,
        };
    }

    // تولید شماره سفارش خودکار
    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -5));
            }
        });
    }
}
