<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\OrderReturnItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderReturnController extends Controller
{
    public function create($id)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);

        // Check if a return already exists
        if ($order->returns()->exists()) {
            return redirect()->route('account.orders')->with('error', 'A return request already exists for this order.');
        }

        // Must be delivered or similar to allow return
        if (!in_array($order->status, ['delivered'])) {
            return redirect()->route('account.orders')->with('error', 'You can only request returns for delivered orders.');
        }

        return view('account.returns.create', compact('order'));
    }

    public function store(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'reason' => 'required|string',
            'customer_notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:order_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.reason' => 'nullable|string',
        ]);

        $return = OrderReturn::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'status' => 'requested',
            'reason' => $validated['reason'],
            'customer_notes' => $validated['customer_notes'],
        ]);

        foreach ($validated['items'] as $itemData) {
            OrderReturnItem::create([
                'order_return_id' => $return->id,
                'order_item_id' => $itemData['item_id'],
                'quantity' => $itemData['quantity'],
                'reason' => $itemData['reason'] ?? null,
            ]);
        }

        $order->update(['status' => 'refund_requested']);
        
        return redirect()->route('account.order.detail', $order->id)->with('success', 'Return requested successfully.');
    }
}
