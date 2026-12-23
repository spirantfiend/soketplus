<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderReturn;
use Illuminate\Http\Request;

class OrderReturnController extends Controller
{
    public function index()
    {
        $returns = OrderReturn::with('order', 'user')->latest()->paginate(15);
        return view('admin.returns.index', compact('returns'));
    }

    public function show($id)
    {
        $return = OrderReturn::with('order.items', 'user', 'items.orderItem.product.primaryImage')->findOrFail($id);
        return view('admin.returns.show', compact('return'));
    }

    public function updateStatus(Request $request, $id)
    {
        $return = OrderReturn::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:requested,approved,processing,completed,rejected',
            'refund_type' => 'nullable|in:full,partial,store_credit',
            'refund_amount' => 'nullable|numeric|min:0',
            'admin_notes' => 'nullable|string',
        ]);

        $return->update($validated);

        if ($validated['status'] === 'completed') {
            $return->order->update(['status' => 'refunded']);
        }

        return back()->with('success', 'Return/Refund status updated successfully.');
    }
}
