<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = QuoteRequest::with('product');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $quotes = $query->latest()->paginate(15)->withQueryString();

        return view('admin.quotes.index', compact('quotes'));
    }

    public function show($id)
    {
        $quote = QuoteRequest::with('product.primaryImage')->findOrFail($id);
        return view('admin.quotes.show', compact('quote'));
    }

    public function updateStatus(Request $request, $id)
    {
        $quote = QuoteRequest::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,contacted,quoted,converted,closed',
            'admin_notes' => 'nullable|string',
        ]);

        $quote->update($validated);

        return back()->with('success', 'Quote inquiry updated.');
    }
}
