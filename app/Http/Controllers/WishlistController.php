<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class WishlistController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['toggle']),
        ];
    }
    public function index()
    {
        $userId = Auth::id();

        $wishlists = Wishlist::with('product.primaryImage', 'product.brand', 'product.category')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(12);

        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $userId = Auth::id();
        $sessionId = Session::getId();
        $productId = (int) $request->product_id;

        $query = Wishlist::where('product_id', $productId);
        
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId)->whereNull('user_id');
        }

        $wishlist = $query->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['status' => false, 'message' => 'Removed from your wishlist.']);
        }

        $product = \App\Models\Product::find($productId);

        Wishlist::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'product_id' => $productId,
            'added_price' => $product ? $product->price : null,
        ]);

        return response()->json(['status' => true, 'message' => 'Saved to your wishlist!']);
    }

    public function moveToCart(Request $request, \App\Services\CartService $cartService)
    {
        $request->validate([
            'wishlist_id' => 'required|integer'
        ]);

        $wishlist = Wishlist::where('id', $request->wishlist_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Add to Cart
        $result = $cartService->addItem($wishlist->product_id, 1);
        
        if ($result['success']) {
            $wishlist->delete();
            return redirect()->back()->with('success', 'Item moved to your basket.');
        }

        return redirect()->back()->with('error', $result['message']);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'wishlist_id' => 'required|integer'
        ]);

        Wishlist::where('id', $request->wishlist_id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->back()->with('success', 'Item removed from wishlist.');
    }
}
