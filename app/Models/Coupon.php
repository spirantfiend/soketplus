<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    // Coupon Types:
    public const TYPE_PERCENTAGE = 'percentage';
    public const TYPE_FIXED = 'fixed';
    public const TYPE_FREE_SHIPPING = 'free_shipping';
    public const TYPE_BUY_X_GET_Y = 'buy_x_get_y';

    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'buy_x_qty',
        'get_y_qty',
        'get_y_product_id',
        'min_spend',
        'max_discount',
        'specific_product_id',
        'specific_category_id',
        'specific_brand_id',
        'specific_user_id',
        'first_order_only',
        'usage_limit',
        'per_customer_limit',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_spend' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'buy_x_qty' => 'integer',
            'get_y_qty' => 'integer',
            'usage_limit' => 'integer',
            'per_customer_limit' => 'integer',
            'used_count' => 'integer',
            'first_order_only' => 'boolean',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function specificProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'specific_product_id');
    }

    public function specificCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'specific_category_id');
    }

    public function specificBrand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'specific_brand_id');
    }

    public function specificUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'specific_user_id');
    }

    public function getYProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'get_y_product_id');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    /**
     * Validate coupon eligibility with all conditions
     */
    public function validateEligibility($cart, ?User $user = null, ?string $email = null): array
    {
        if (!$this->is_active) {
            return ['valid' => false, 'message' => 'This coupon is currently inactive.'];
        }

        // 1. Date Range
        if ($this->starts_at && now()->lt($this->starts_at)) {
            return ['valid' => false, 'message' => "This coupon will become valid on {$this->starts_at->format('M d, Y')}."];
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            return ['valid' => false, 'message' => 'This coupon has expired.'];
        }

        // 2. Total Usage Limit
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return ['valid' => false, 'message' => 'This coupon has reached its maximum global redemption limit.'];
        }

        // 3. Minimum Order Spend
        $subtotal = (float) ($cart->subtotal ?? 0);
        if ($this->min_spend && $subtotal < (float) $this->min_spend) {
            $diff = number_format((float) $this->min_spend, 2);
            return ['valid' => false, 'message' => "Coupon requires a minimum order subtotal of ৳{$diff}."];
        }

        // 4. Specific Customer (User ID restriction)
        if ($this->specific_user_id) {
            if (!$user || $user->id !== $this->specific_user_id) {
                return ['valid' => false, 'message' => 'This exclusive coupon is assigned to a specific customer account.'];
            }
        }

        // 5. First Order Condition
        if ($this->first_order_only) {
            if (!$user && !$email) {
                return ['valid' => false, 'message' => 'Please log in to use this first-order discount voucher.'];
            }

            $hasOrders = false;
            if ($user) {
                $hasOrders = Order::where('user_id', $user->id)->exists();
            } elseif ($email) {
                $hasOrders = Order::where('customer_email', $email)->exists();
            }

            if ($hasOrders) {
                return ['valid' => false, 'message' => 'This voucher is exclusively reserved for your first order.'];
            }
        }

        // 6. Per Customer Limit
        if ($this->per_customer_limit) {
            $userUsageCount = 0;
            if ($user) {
                $userUsageCount = $this->usages()->where('user_id', $user->id)->count();
            } elseif ($email) {
                $userUsageCount = $this->usages()->where('customer_email', $email)->count();
            }

            if ($userUsageCount >= $this->per_customer_limit) {
                return ['valid' => false, 'message' => "You have already reached the maximum usage limit ({$this->per_customer_limit} times) for this coupon."];
            }
        }

        // 7. Cart Items & Specific Scope Matching (Product / Category / Brand / Buy X Get Y)
        $cartItems = $cart->items ?? collect();

        if ($this->specific_product_id) {
            $hasProduct = $cartItems->contains(fn($item) => $item->product_id == $this->specific_product_id);
            if (!$hasProduct) {
                $pName = $this->specificProduct->name ?? 'the designated product';
                return ['valid' => false, 'message' => "Coupon only applies to orders containing {$pName}."];
            }
        }

        if ($this->specific_category_id) {
            $catIds = array_merge([$this->specific_category_id], $this->specificCategory ? $this->specificCategory->getAllDescendantIds() : []);
            $hasCatProduct = $cartItems->contains(function ($item) use ($catIds) {
                return $item->product && in_array($item->product->category_id, $catIds);
            });
            if (!$hasCatProduct) {
                $cName = $this->specificCategory->name ?? 'the selected category';
                return ['valid' => false, 'message' => "Coupon is only applicable to products in the '{$cName}' category."];
            }
        }

        if ($this->specific_brand_id) {
            $hasBrand = $cartItems->contains(function ($item) {
                return $item->product && $item->product->brand_id == $this->specific_brand_id;
            });
            if (!$hasBrand) {
                $bName = $this->specificBrand->name ?? 'the selected manufacturer';
                return ['valid' => false, 'message' => "Coupon requires at least one product from brand '{$bName}'."];
            }
        }

        // 8. Buy X Get Y Condition Check
        if ($this->type === self::TYPE_BUY_X_GET_Y) {
            $requiredX = $this->buy_x_qty ?: 1;
            
            // Check matching items in cart (either specific product or any cart items)
            $qualifyingQty = 0;
            foreach ($cartItems as $item) {
                if ($this->specific_product_id) {
                    if ($item->product_id == $this->specific_product_id) {
                        $qualifyingQty += $item->quantity;
                    }
                } else {
                    $qualifyingQty += $item->quantity;
                }
            }

            if ($qualifyingQty < $requiredX) {
                return ['valid' => false, 'message' => "Buy {$requiredX} items to activate Buy X Get Y deal (Current eligible: {$qualifyingQty})."];
            }
        }

        return ['valid' => true, 'message' => 'Coupon is valid.'];
    }

    /**
     * Calculate discount amount given the cart
     */
    public function calculateDiscountForCart($cart, float $shippingFee = 0.0): float
    {
        $subtotal = (float) ($cart->subtotal ?? 0);
        $cartItems = $cart->items ?? collect();

        // 1. Free Shipping
        if ($this->type === self::TYPE_FREE_SHIPPING) {
            // Discounts the shipping fee completely
            return max(0.0, (float) $shippingFee);
        }

        // 2. Buy X Get Y
        if ($this->type === self::TYPE_BUY_X_GET_Y) {
            $buyX = max(1, $this->buy_x_qty ?: 1);
            $getY = max(1, $this->get_y_qty ?: 1);

            // Find qualifying items
            $qualifyingQty = 0;
            $unitPrice = 0.0;
            foreach ($cartItems as $item) {
                if ($this->specific_product_id) {
                    if ($item->product_id == $this->specific_product_id) {
                        $qualifyingQty += $item->quantity;
                        $unitPrice = (float) $item->unit_price;
                    }
                } else {
                    $qualifyingQty += $item->quantity;
                    $unitPrice = min($unitPrice ?: (float) $item->unit_price, (float) $item->unit_price);
                }
            }

            // Number of complete sets achieved
            $sets = intdiv($qualifyingQty, $buyX);
            $freeUnits = $sets * $getY;

            // If specific free product defined, discount price of Y units
            if ($this->get_y_product_id && $this->getYProduct) {
                $yPrice = (float) $this->getYProduct->final_price;
                $discount = $freeUnits * $yPrice;
            } else {
                $discount = $freeUnits * $unitPrice;
            }

            if ($this->max_discount && $discount > (float) $this->max_discount) {
                return (float) $this->max_discount;
            }
            return min($discount, $subtotal);
        }

        // 3. Percentage or Fixed on Eligible Items or Entire Subtotal
        $eligibleTotal = $subtotal;

        if ($this->specific_product_id || $this->specific_category_id || $this->specific_brand_id) {
            $catIds = $this->specific_category_id 
                ? array_merge([$this->specific_category_id], $this->specificCategory ? $this->specificCategory->getAllDescendantIds() : [])
                : [];

            $eligibleTotal = 0.0;
            foreach ($cartItems as $item) {
                $matches = true;
                if ($this->specific_product_id && $item->product_id != $this->specific_product_id) {
                    $matches = false;
                }
                if ($this->specific_category_id && (!$item->product || !in_array($item->product->category_id, $catIds))) {
                    $matches = false;
                }
                if ($this->specific_brand_id && (!$item->product || $item->product->brand_id != $this->specific_brand_id)) {
                    $matches = false;
                }

                if ($matches) {
                    $eligibleTotal += (float) $item->subtotal;
                }
            }
        }

        if ($this->type === self::TYPE_PERCENTAGE) {
            $discount = ($eligibleTotal * (float) $this->value) / 100;
            if ($this->max_discount && $discount > (float) $this->max_discount) {
                return (float) $this->max_discount;
            }
            return (float) $discount;
        }

        // Fixed Amount
        $discount = (float) $this->value;
        if ($this->max_discount && $discount > (float) $this->max_discount) {
            $discount = (float) $this->max_discount;
        }

        return min($discount, $eligibleTotal);
    }
}
