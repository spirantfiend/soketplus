<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with('product')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('comment', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($p) use ($search) {
                      $p->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $reviews = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Review::count(),
            'approved' => Review::where('status', 'approved')->count(),
            'pending' => Review::where('status', 'pending')->count(),
            'average_rating' => round(Review::where('status', 'approved')->avg('rating') ?: 5.0, 1),
        ];

        return view('admin.reviews.index', compact('reviews', 'stats'));
    }

    public function updateStatus(Request $request, Review $review)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,hidden',
        ]);
        
        $review->update(['status' => $validated['status']]);

        return back()->with('success', "Review #{$review->id} status updated to {$validated['status']}.");
    }

    public function toggleFeature(Review $review)
    {
        $review->update([
            'is_featured' => !$review->is_featured
        ]);

        $status = $review->is_featured ? 'featured' : 'un-featured';
        return back()->with('success', "Review #{$review->id} has been {$status}.");
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', "Review #{$review->id} has been permanently deleted.");
    }
}
