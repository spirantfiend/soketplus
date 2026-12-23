<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CompareController extends Controller
{
    private const MAX_PRODUCTS = 4;

    public function index()
    {
        $productIds = Session::get('compare', []);
        
        $products = collect();
        if (!empty($productIds)) {
            $products = Product::with(['primaryImage', 'brand', 'reviews'])
                ->whereIn('id', $productIds)
                ->get()
                // Sort by the order they were added to the session
                ->sortBy(function($product) use ($productIds) {
                    return array_search($product->id, $productIds);
                })
                ->values();
        }

        return view('compare.index', compact('products'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id'
        ]);

        $productId = (int) $request->product_id;
        $compare = Session::get('compare', []);

        if (in_array($productId, $compare)) {
            return response()->json([
                'success' => false,
                'message' => 'Product is already in the comparison list.'
            ]);
        }

        if (count($compare) >= self::MAX_PRODUCTS) {
            return response()->json([
                'success' => false,
                'message' => 'You can only compare up to ' . self::MAX_PRODUCTS . ' products at a time.'
            ]);
        }

        $compare[] = $productId;
        Session::put('compare', $compare);

        return response()->json([
            'success' => true,
            'message' => 'Added to comparison list.',
            'count' => count($compare)
        ]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer'
        ]);

        $productId = (int) $request->product_id;
        $compare = Session::get('compare', []);

        $compare = array_filter($compare, fn($id) => $id !== $productId);
        Session::put('compare', array_values($compare));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Removed from comparison list.',
                'count' => count($compare)
            ]);
        }

        return redirect()->back()->with('success', 'Product removed from comparison.');
    }

    public function clear()
    {
        Session::forget('compare');
        
        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'count' => 0]);
        }
        
        return redirect()->route('shop.index')->with('success', 'Comparison list cleared.');
    }
}
