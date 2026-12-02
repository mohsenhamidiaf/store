<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number', 'user_id', 'receiver_name', 'receiver_phone',
        'shipping_address', 'subtotal', 'discount', 'shipping_cost', 'total',
        'coupon_id', 'status', 'payment_method', 'payment_ref', 'note', 'paid_at',
        'payment_gateway', 'payment_session_id', 'payment_transaction_id', 'payment_expires_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:0',
        'discount' => 'decimal:0',
        'shipping_cost' => 'decimal:0',
        'total' => 'decimal:0',
        'paid_at' => 'datetime',
        'payment_expires_at'    => 'datetime',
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

    /**
     * تولید شماره سفارش یکتا پیش از ذخیره رکورد.
     *
     * شناسه اصلی (id) قبل از INSERT هنوز ساخته نشده است؛ بنابراین
     * نباید برای تولید شماره سفارش به آن تکیه کنیم یا داخل رویداد
     * creating دوباره saveQuietly() را اجرا کنیم.
     */
    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            if (blank($order->order_number)) {
                // ORD- + 16 کاراکتر تصادفی = حداکثر 20 کاراکتر
                $order->order_number = 'ORD-' . Str::upper(Str::random(16));
            }
        });
    }

    public function paymentAttempts(): HasMany {
        return $this->hasMany(paymentAttempts::class);
    }
}
