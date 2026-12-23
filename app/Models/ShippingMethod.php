<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = [
        'name',
        'code',
        'cost',
        'estimated_delivery',
        'min_order_free',
        'description',
        'is_active',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'cost' => 'decimal:2',
            'min_order_free' => 'decimal:2',
            'is_active' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('display_order')->orderBy('cost');
    }

    public function calculateCost(float $subtotal): float
    {
        if ($this->min_order_free && $subtotal >= (float) $this->min_order_free) {
            return 0.00;
        }
        return (float) $this->cost;
    }
}
