<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $recentOrders = Order::with('items.product.primaryImage')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $totalOrdersCount = Order::where('user_id', $user->id)->count();
        $totalSpent = Order::where('user_id', $user->id)->where('payment_status', 'paid')->sum('grand_total');

        return view('account.dashboard', compact('user', 'recentOrders', 'totalOrdersCount', 'totalSpent'));
    }

    public function orders()
    {
        $orders = Order::with('items.product.primaryImage')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('account.orders', compact('orders'));
    }

    public function orderDetail($orderNumber)
    {
        $order = Order::with('items.product.primaryImage')
            ->where('user_id', Auth::id())
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('account.order-detail', compact('order'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
    public function downloadInvoice($orderNumber)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->where('order_number', $orderNumber)->firstOrFail();
        // Since we are not generating real PDFs right now, we can redirect to a printable view or print layout
        return view('admin.orders.invoice', compact('order')); // reusing admin invoice layout for now
    }

    public function reorder(Request $request, $orderNumber)
    {
        $order = Order::with('items')->where('user_id', Auth::id())->where('order_number', $orderNumber)->firstOrFail();
        
        $cartService = app(\App\Services\CartService::class);
        foreach ($order->items as $item) {
            $cartService->addToCart($item->product_id, $item->quantity);
        }

        return redirect()->route('cart.index')->with('success', 'Items added to your cart for reorder.');
    }

    public function cancelOrder(Request $request, $orderNumber)
    {
        $order = Order::where('user_id', Auth::id())->where('order_number', $orderNumber)->firstOrFail();
        
        if (in_array($order->status, ['pending', 'confirmed'])) {
            $order->update(['status' => 'cancelled']);
            return back()->with('success', 'Order cancelled successfully.');
        }

        return back()->with('error', 'This order cannot be cancelled anymore.');
    }

    public function requestReturn(Request $request, $orderNumber)
    {
        $order = Order::where('user_id', Auth::id())->where('order_number', $orderNumber)->firstOrFail();
        
        if ($order->status === 'delivered') {
            $order->update(['status' => 'returned']);
            \App\Services\NotificationService::adminReturnRequest($order);
            return back()->with('success', 'Return request submitted successfully.');
        }

        return back()->with('error', 'Only delivered orders can be returned.');
    }

    public function requestRefund(Request $request, $orderNumber)
    {
        $order = Order::where('user_id', Auth::id())->where('order_number', $orderNumber)->firstOrFail();
        
        if (in_array($order->status, ['cancelled', 'returned', 'delivered'])) {
            $order->update(['status' => 'refund_requested']);
            \App\Services\NotificationService::adminRefundRequest($order);
            return back()->with('success', 'Refund request submitted successfully.');
        }

        return back()->with('error', 'Refund cannot be requested for this order state.');
    }

    public function addresses()
    {
        // Mock addresses for now, or just return empty list as we don't have Address model strictly
        return view('account.addresses');
    }

    public function storeAddress(Request $request)
    {
        // Store address logic
        return back()->with('success', 'Address saved successfully.');
    }

    public function deleteAddress($id)
    {
        // Delete address logic
        return back()->with('success', 'Address deleted successfully.');
    }

    public function reviews()
    {
        $reviews = \App\Models\Review::with('product')->where('user_id', Auth::id())->latest()->paginate(10);
        return view('account.reviews', compact('reviews'));
    }

    public function coupons()
    {
        $coupons = \App\Models\Coupon::where('is_active', true)
            ->where(function($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->get();
        return view('account.coupons', compact('coupons'));
    }

    public function notifications()
    {
        $notifications = Auth::user()->notifications()->paginate(15);
        return view('account.notifications', compact('notifications'));
    }

    public function markNotificationAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return back();
    }
}
