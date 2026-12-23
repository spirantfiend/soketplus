<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('orders')
            ->withSum('orders as total_spent', 'grand_total');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'orders_desc') {
                $query->orderByDesc('orders_count');
            } elseif ($request->sort === 'spent_desc') {
                $query->orderByDesc('total_spent');
            } elseif ($request->sort === 'newest') {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $customers = $query->paginate(20)->withQueryString();

        $stats = [
            'total_customers' => User::count(),
            'ordering_customers' => User::has('orders')->count(),
            'total_customer_revenue' => Order::whereNotNull('user_id')->sum('grand_total'),
            'guest_order_revenue' => Order::whereNull('user_id')->sum('grand_total'),
        ];

        return view('admin.customers.index', compact('customers', 'stats'));
    }

    public function show(User $customer)
    {
        $customer->loadCount('orders');
        $customer->loadSum('orders as total_spent', 'grand_total');

        $orders = $customer->orders()->with('items')->latest()->paginate(10);
        $reviews = $customer->reviews()->with('product')->latest()->take(10)->get();

        return view('admin.customers.show', compact('customer', 'orders', 'reviews'));
    }
}
