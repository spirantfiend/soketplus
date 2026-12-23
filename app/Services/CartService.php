<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function getCart(): Cart
    {
        $sessionId = Session::getId();
        $userId = Auth::id();

        if ($userId) {
            $cart = Cart::where('user_id', $userId)->first();
            if (!$cart) {
                // If there's an existing guest cart for this session, attach it to user
                $cart = Cart::where('session_id', $sessionId)->first();
                if ($cart) {
                    $cart->update(['user_id' => $userId]);
                } else {
                    $cart = Cart::create(['user_id' => $userId, 'session_id' => $sessionId]);
                }
            }
            return $cart->load(['items.product.primaryImage', 'items.variant']);
        }

        $cart = Cart::firstOrCreate(['session_id' => $sessionId]);
        return $cart->load(['items.product.primaryImage', 'items.variant']);
    }

    public function addItem(int $productId, int $quantity = 1, ?int $variantId = null): array
    {
        $product = Product::findOrFail($productId);
        $variant = $variantId ? ProductVariant::find($variantId) : null;

        $price = $variant ? $variant->price : $product->price;
        $availableStock = $variant ? $variant->stock_quantity : $product->stock_quantity;

        if ($availableStock < $quantity) {
            return [
                'success' => false,
                'message' => "Only {$availableStock} units currently available in stock.",
            ];
        }

        $cart = $this->getCart();

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('variant_id', $variantId)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;
            if ($newQuantity > $availableStock) {
                return [
                    'success' => false,
                    'message' => "Cannot exceed total available stock ({$availableStock}).",
                ];
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'variant_id' => $variantId,
                'quantity' => $quantity,
                'price' => $price,
            ]);
        }

        $cart->load(['items.product.promotions', 'items.variant']);
        $this->recalculateDiscount($cart);

        return [
            'success' => true,
            'message' => "Added {$product->name} to cart!",
            'cart_count' => $cart->fresh()->total_items_count,
            'cart_subtotal' => $cart->fresh()->subtotal,
        ];
    }

    public function updateItem(int $itemId, int $quantity): bool
    {
        $cart = $this->getCart();
        $item = CartItem::where('cart_id', $cart->id)->where('id', $itemId)->first();

        if (!$item) {
            return false;
        }

        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $quantity]);
        }

        $cart->load(['items.product.promotions', 'items.variant']);
        $this->recalculateDiscount($cart);
        return true;
    }

    public function removeItem(int $itemId): bool
    {
        $cart = $this->getCart();
        $deleted = CartItem::where('cart_id', $cart->id)->where('id', $itemId)->delete();
        $cart->load(['items.product.promotions', 'items.variant']);
        $this->recalculateDiscount($cart);
        return (bool) $deleted;
    }

    public function applyCoupon(string $code): array
    {
        $cart = $this->getCart();
        $user = auth()->user();

        $coupon = Coupon::where('code', strtoupper(trim($code)))->first();

        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid promotional coupon code.'];
        }

        // Validate all 11 conditions
        $validation = $coupon->validateEligibility($cart, $user, $user?->email);
        if (!$validation['valid']) {
            return ['success' => false, 'message' => $validation['message']];
        }

        $discount = $coupon->calculateDiscountForCart($cart);

        $cart->update([
            'coupon_code' => $coupon->code,
            'discount_amount' => $discount,
        ]);

        return [
            'success' => true,
            'message' => "Coupon '{$coupon->code}' applied successfully!",
            'discount' => $discount,
            'new_total' => max(0, (float)$cart->subtotal - $discount),
        ];
    }

    public function removeCoupon(): void
    {
        $cart = $this->getCart();
        $cart->update([
            'coupon_code' => null,
            'discount_amount' => 0,
        ]);
    }

    public function clearCart(): void
    {
        $cart = $this->getCart();
        $cart->items()->delete();
        $cart->update(['coupon_code' => null, 'discount_amount' => 0]);
    }

    protected function recalculateDiscount(Cart $cart): void
    {
        // 1. Recalculate Promotional Prices for all cart items
        foreach ($cart->items as $item) {
            $basePrice = $item->variant ? $item->variant->price : $item->product->price;
            $promotion = $item->product->promotions()->active()->first();
            
            $newPrice = $basePrice;
            if ($promotion) {
                $newPrice = $promotion->calculateEffectiveUnitPrice(
                    $basePrice,
                    $item->quantity,
                    $promotion->pivot->special_price,
                    $promotion->pivot->required_quantity
                );
            }
            
            if (abs((float)$item->price - (float)$newPrice) > 0.001) {
                $item->update(['price' => $newPrice]);
            }
        }
        $cart->refresh();

        // 2. Validate and apply coupons
        if ($cart->coupon_code) {
            $coupon = Coupon::where('code', $cart->coupon_code)->first();
            $user = auth()->user();
            if ($coupon) {
                $check = $coupon->validateEligibility($cart, $user, $user?->email);
                if ($check['valid']) {
                    $cart->update(['discount_amount' => $coupon->calculateDiscountForCart($cart)]);
                    return;
                }
            }
            $cart->update(['coupon_code' => null, 'discount_amount' => 0]);
        }
    }
}
