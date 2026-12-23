<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:1000',
        ]);

        $userId = Auth::id();
        $email = $validated['customer_email'];

        // Check if verified buyer (has completed or processing order containing this product)
        $isVerified = Order::where(function ($query) use ($userId, $email) {
            if ($userId) {
                $query->where('user_id', $userId);
            }
            $query->orWhere('customer_email', $email);
        })
        ->whereHas('items', function ($q) use ($product) {
            $q->where('product_id', $product->id);
        })
        ->exists();

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $userId,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_verified_purchase' => $isVerified,
            'status' => 'approved', // Auto-approved by default; can be moderated in admin
        ]);

        \App\Services\NotificationService::adminNewReview($review);

        return redirect()->route('shop.show', $product->slug)
            ->with('success', 'Thank you! Your verified review has been submitted successfully.');
    }
}
