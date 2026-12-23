<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'coupon_code',
        'discount_amount',
    ];

    protected function casts(): array
    {
        return [
            'discount_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum(function ($item) {
            return $item->quantity * $item->price;
        });
    }

    public function getTaxAmountAttribute(): float
    {
        return (float) $this->items->sum(function ($item) {
            $rate = $item->product ? ($item->product->tax_rate ?? 0) : 0;
            return ($item->quantity * $item->price) * ($rate / 100);
        });
    }

    public function getDeliveryChargeAttribute(): float
    {
        $subtotal = $this->subtotal;
        if ($subtotal == 0) {
            return 0.0;
        }
        // Free shipping for orders over ৳5000, otherwise ৳100 flat rate
        return $subtotal >= 5000 ? 0.0 : 100.0;
    }

    public function getTotalAttribute(): float
    {
        $total = ($this->subtotal - (float) $this->discount_amount) + $this->tax_amount + $this->delivery_charge;
        return max(0, $total);
    }

    public function getTotalItemsCountAttribute(): int
    {
        return (int) $this->items->sum('quantity');
    }
}
