<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'session_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getSubtotalAttribute(): int
    {
        return (int) $this->items->sum(fn($i) => $i->price * $i->quantity);
    }

    public function getTotalCountAttribute(): int
    {
        return (int) $this->items->sum('quantity');
    }
}
