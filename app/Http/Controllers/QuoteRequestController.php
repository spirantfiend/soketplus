<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:150',
            'company_name' => 'nullable|string|max:150',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:150',
            'product_id' => 'nullable|exists:products,id',
            'estimated_quantity' => 'required|integer|min:1',
            'project_type' => 'nullable|string|max:100',
            'project_details' => 'required|string|max:2000',
        ]);

        QuoteRequest::create($request->all());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your wholesale quote request has been received. An electrical engineering representative will contact you within 2 business hours.',
            ]);
        }

        return back()->with('success', 'Your quote request has been submitted successfully.');
    }
}
