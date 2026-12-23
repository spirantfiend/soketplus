<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('warning', 'Your shopping cart is empty.');
        }

        $shippingMethods = ShippingMethod::active()->get();
        if ($shippingMethods->isEmpty()) {
            // Fallback default
            $defaultShippingCost = 60.00;
        } else {
            $defaultShippingCost = $shippingMethods->first()->calculateCost((float)$cart->subtotal);
        }

        $user = Auth::user();

        return view('checkout.index', compact(
            'cart',
            'shippingMethods',
            'defaultShippingCost',
            'user'
        ));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => ['required', 'string', 'regex:/^(?:\+?880|0)?1[3-9]\d{8}$/'],
            'address_line1' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'upazila' => 'required|string|max:100',
            'area' => 'nullable|string|max:100',
            'state_zone' => 'required|string|max:100',
            'shipping_method' => 'required|string',
            'payment_method' => 'required|in:cod,bank_transfer,bkash_manual,nagad_manual',
            'order_notes' => 'nullable|string|max:500',
            'company_name' => 'nullable|string|max:150',
            'company_vat_number' => 'nullable|string|max:50',
        ]);

        $cart = $this->cartService->getCart();
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cart->subtotal;
        $discount = (float) $cart->discount_amount;

        $shippingMethod = ShippingMethod::where('code', $request->shipping_method)->where('is_active', true)->first();
        $shippingCost = $shippingMethod ? $shippingMethod->calculateCost($subtotal) : 60.00;
        $courierName = $shippingMethod ? $shippingMethod->name : 'Standard Courier';
        
        $taxAmount = (float) $cart->tax_amount;

        $grandTotal = max(0, ($subtotal - $discount) + $shippingCost + $taxAmount);

        DB::beginTransaction();
        try {
            // 1. Create Order
            $orderNumber = Order::generateOrderNumber();
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city' => $request->city,
                'upazila' => $request->upazila,
                'area' => $request->area,
                'state_zone' => $request->state_zone,
                'postal_code' => $request->postal_code,
                'order_notes' => $request->order_notes,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discount,
                'grand_total' => $grandTotal,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $request->payment_method,
                'courier_name' => $courierName,
                'company_name' => $request->company_name,
                'company_vat_number' => $request->company_vat_number,
            ]);

            // 2. Create Items & Deduct Stock
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'product_name' => $item->product->name,
                    'sku' => $item->variant ? $item->variant->sku : $item->product->sku,
                    'variant_name' => $item->variant ? $item->variant->name : null,
                    'unit_price' => $item->price,
                    'quantity' => $item->quantity,
                    'total_price' => $item->price * $item->quantity,
                ]);

                // Deduct Product & Variant Stock
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->decrement('stock_quantity', min($product->stock_quantity, $item->quantity));
                    $product->refresh(); // Get updated stock

                    if ($product->stock_quantity == 0) {
                        \App\Services\NotificationService::adminOutOfStock($product);
                    } elseif ($product->stock_quantity <= 5) { // Assuming 5 is the low stock threshold
                        \App\Services\NotificationService::adminLowStock($product);
                    }
                }

                if ($item->variant_id) {
                    $variant = ProductVariant::find($item->variant_id);
                    if ($variant) {
                        $variant->decrement('stock_quantity', min($variant->stock_quantity, $item->quantity));
                    }
                }
            }

            // 3. Increment coupon usage and log usage details if used
            if ($cart->coupon_code) {
                $appliedCoupon = \App\Models\Coupon::where('code', $cart->coupon_code)->first();
                if ($appliedCoupon) {
                    $appliedCoupon->increment('used_count');
                    \App\Models\CouponUsage::create([
                        'coupon_id' => $appliedCoupon->id,
                        'user_id' => $user?->id,
                        'order_id' => $order->id,
                        'customer_email' => $order->customer_email,
                        'discount_amount' => $order->discount_amount,
                    ]);
                }
            }

            // 5. Clear Cart
            $this->cartService->clearCart();

            DB::commit();

            // 6. Dispatch Order Notification Emails (Non-blocking)
            try {
                if ($order->customer_email) {
                    \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderConfirmationMail($order));
                }
                
                \App\Services\NotificationService::customerOrderPlaced($order);
                \App\Services\NotificationService::adminNewOrder($order);
                $adminEmail = Setting::get('contact_email', 'sales@soketplus.com');
                if ($adminEmail) {
                    \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminNewOrderAlertMail($order));
                }
            } catch (\Throwable $mailError) {
                \Illuminate\Support\Facades\Log::warning('Order confirmation email could not be sent: ' . $mailError->getMessage());
            }

            // 7. Process Payment through Gateway Architecture
            try {
                $gateway = \App\Services\Payment\PaymentGatewayFactory::make($request->payment_method);
                $paymentResponse = $gateway->processPayment($order);
                
                if ($paymentResponse->isSuccess && $paymentResponse->redirectUrl) {
                    return redirect($paymentResponse->redirectUrl);
                }
                
                if (!$paymentResponse->isSuccess) {
                    \Illuminate\Support\Facades\Log::error('Payment gateway failed: ' . $paymentResponse->message);
                    return redirect()->route('checkout.success', $order->order_number)->with('error', 'Order placed, but payment gateway initialization failed: ' . $paymentResponse->message);
                }

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Payment processing exception: ' . $e->getMessage());
                // Fallback gracefully
            }

            return redirect()->route('checkout.success', $order->order_number);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error processing order: ' . $e->getMessage())->withInput();
        }
    }

    public function success($orderNumber)
    {
        $order = Order::with('items.product.primaryImage')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $bankDetails = Setting::get('bank_details');

        return view('checkout.success', compact('order', 'bankDetails'));
    }
}
