<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Promotion extends Model
{
    // 8 Promotion Types:
    public const TYPE_FLASH_SALE = 'flash_sale';
    public const TYPE_CATEGORY_SALE = 'category_sale';
    public const TYPE_PRODUCT_SALE = 'product_sale';
    public const TYPE_SEASONAL_SALE = 'seasonal_sale';
    public const TYPE_NEW_CUSTOMER_DISCOUNT = 'new_customer_discount';
    public const TYPE_FIRST_ORDER_OFFER = 'first_order_offer';
    public const TYPE_FREE_SHIPPING = 'free_shipping';
    public const TYPE_BUNDLE_OFFER = 'bundle_offer';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'banner_image',
        'badge_text',
        'type',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'max_discount_cap',
        'specific_category_id',
        'specific_brand_id',
        'bundle_price',
        'starts_at',
        'ends_at',
        'is_active',
        'is_featured',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount_cap' => 'decimal:2',
            'bundle_price' => 'decimal:2',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'display_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'specific_category_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'specific_brand_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'promotion_product')
            ->withPivot('special_price', 'required_quantity')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function isRunning(): bool
    {
        if (!$this->is_active) return false;
        if ($this->starts_at && now()->lt($this->starts_at)) return false;
        if ($this->ends_at && now()->gt($this->ends_at)) return false;
        return true;
    }

    public function getTimeRemainingAttribute(): ?string
    {
        if (!$this->ends_at || $this->ends_at->isPast()) return null;
        $diff = now()->diff($this->ends_at);
        return sprintf('%02dd %02dh %02dm', $diff->days, $diff->h, $diff->i);
    }

    public function calculateEffectiveUnitPrice(float $basePrice, int $quantity, ?float $pivotSpecialPrice = null, ?int $pivotRequiredQty = null): float
    {
        if (!$this->isRunning()) return $basePrice;

        // Bundle Offer / Buy X Get Y logic
        if ($this->type === self::TYPE_BUNDLE_OFFER) {
            $requiredQty = ($pivotRequiredQty && $pivotRequiredQty > 1) ? $pivotRequiredQty : 2; // Default to 2 for BOGO if not specified or 1
            if ($quantity >= $requiredQty) {
                // Apply discount to the items
                if ($this->discount_type === 'percentage') {
                    return $basePrice - ($basePrice * ($this->discount_value / 100));
                } elseif ($this->discount_type === 'fixed') {
                    return max(0, $basePrice - $this->discount_value);
                }
            }
            return $basePrice; // No discount if required qty not met
        }

        // Other item-level promotions
        if ($pivotSpecialPrice && $pivotSpecialPrice > 0) {
            return min($basePrice, (float) $pivotSpecialPrice);
        }

        if ($this->discount_type === 'percentage') {
            return $basePrice - ($basePrice * ($this->discount_value / 100));
        } elseif ($this->discount_type === 'fixed') {
            return max(0, $basePrice - $this->discount_value);
        }

        return $basePrice;
    }
}
