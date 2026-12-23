<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'address_line1',
        'address_line2',
        'city',
        'upazila',
        'area',
        'state_zone',
        'postal_code',
        'order_notes',
        'subtotal',
        'shipping_cost',
        'tax_amount',
        'discount_amount',
        'grand_total',
        'status',
        'payment_status',
        'payment_method',
        'courier_name',
        'tracking_number',
        'company_name',
        'company_vat_number',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(OrderReturn::class);
    }

    public function delivery(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(OrderDelivery::class);
    }

    public static function generateOrderNumber(): string
    {
        $date = date('Ymd');
        
        // Get the latest order from today to determine the sequence
        $lastOrder = self::whereDate('created_at', date('Y-m-d'))->latest('id')->first();
        
        $sequence = 1;
        if ($lastOrder && preg_match('/^SP-\d{8}-(\d{5})$/', $lastOrder->order_number, $matches)) {
            $sequence = (int) $matches[1] + 1;
        } elseif ($lastOrder) {
            // Fallback if previous order of the day doesn't match the format
            $sequence = self::whereDate('created_at', date('Y-m-d'))->count() + 1;
        }

        return sprintf("SP-%s-%05d", $date, $sequence);
    }

    public const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'packed' => 'Packed',
        'shipped' => 'Shipped',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'returned' => 'Returned',
        'refund_requested' => 'Refund Requested',
        'refunded' => 'Refunded',
        'failed' => 'Failed',
    ];

    public function getFormattedStatusAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
            'confirmed' => 'bg-cyan-100 text-cyan-800 border-cyan-200',
            'processing' => 'bg-blue-100 text-blue-800 border-blue-200',
            'packed' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'shipped' => 'bg-purple-100 text-purple-800 border-purple-200',
            'out_for_delivery' => 'bg-fuchsia-100 text-fuchsia-800 border-fuchsia-200',
            'delivered' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'cancelled', 'failed' => 'bg-rose-100 text-rose-800 border-rose-200',
            'returned' => 'bg-orange-100 text-orange-800 border-orange-200',
            'refund_requested' => 'bg-pink-100 text-pink-800 border-pink-200',
            'refunded' => 'bg-stone-100 text-stone-800 border-stone-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }
}
