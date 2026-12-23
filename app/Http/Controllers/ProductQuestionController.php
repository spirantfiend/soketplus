<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductQuestionController extends Controller
{
    public function store(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'question' => 'required|string',
        ]);

        ProductQuestion::create([
            'product_id' => $product->id,
            'user_id' => Auth::check() ? Auth::id() : null,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'question' => $validated['question'],
            'is_approved' => false, // Requires admin approval to be public
        ]);

        return back()->with('success', 'Your question has been submitted and is awaiting an answer from our experts.');
    }
}
