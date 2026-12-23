<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        return view('cart.index', compact('cart'));
    }

    public function summary()
    {
        $cart = $this->cartService->getCart();
        return response()->json([
            'count' => $cart->total_items_count,
            'subtotal' => $cart->subtotal,
            'tax' => $cart->tax_amount,
            'delivery' => $cart->delivery_charge,
            'discount' => (float) $cart->discount_amount,
            'total' => $cart->total,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        $quantity = (int) ($request->quantity ?? 1);
        $result = $this->cartService->addItem($request->product_id, $quantity, $request->variant_id);

        return response()->json($result);
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_id' => 'required|integer',
            'quantity' => 'required|integer|min:0',
        ]);

        $success = $this->cartService->updateItem($request->item_id, $request->quantity);
        $cart = $this->cartService->getCart();

        return response()->json([
            'success' => $success,
            'cart_count' => $cart->total_items_count,
            'cart_subtotal' => $cart->subtotal,
            'tax' => $cart->tax_amount,
            'delivery' => $cart->delivery_charge,
            'discount' => (float) $cart->discount_amount,
            'cart_total' => $cart->total,
        ]);
    }

    public function remove($id)
    {
        $success = $this->cartService->removeItem((int) $id);
        $cart = $this->cartService->getCart();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => $success,
                'cart_count' => $cart->total_items_count,
                'cart_subtotal' => $cart->subtotal,
                'tax' => $cart->tax_amount,
                'delivery' => $cart->delivery_charge,
                'discount' => (float) $cart->discount_amount,
                'cart_total' => $cart->total,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $result = $this->cartService->applyCoupon($request->code);

        if ($request->wantsJson()) {
            return response()->json($result);
        }

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }
        return back()->with('error', $result['message']);
    }

    public function removeCoupon()
    {
        $this->cartService->removeCoupon();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Coupon removed']);
        }
        return back()->with('info', 'Coupon removed.');
    }

    public function drawerData()
    {
        $cart = $this->cartService->getCart();
        return view('cart.partials.drawer-content', compact('cart'));
    }
}
