<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index()
    {
        return view('orders.track');
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
            'contact' => 'required|string', // phone or email
        ]);

        $orderNumber = trim($request->order_number);
        $contact = trim($request->contact);

        $order = Order::with('items.product.primaryImage')
            ->where('order_number', $orderNumber)
            ->where(function ($q) use ($contact) {
                $q->where('customer_email', $contact)
                  ->orWhere('customer_phone', $contact);
            })
            ->first();

        if (!$order) {
            return back()->with('error', 'No matching order found. Please verify your Order Number and Email/Phone number.')->withInput();
        }

        return view('orders.track-result', compact('order'));
    }
}
