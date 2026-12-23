<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class ShippingRateController extends Controller
{
    public function index(ShippingZone $shippingZone)
    {
        $rates = $shippingZone->rates()->with('method')->get();
        $methods = ShippingMethod::active()->get();
        return view('admin.shipping_rates.index', compact('shippingZone', 'rates', 'methods'));
    }

    public function store(Request $request, ShippingZone $shippingZone)
    {
        $validated = $request->validate([
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'name' => 'nullable|string|max:255',
            'condition_type' => 'required|in:weight,price',
            'min_condition' => 'required|numeric|min:0',
            'max_condition' => 'nullable|numeric|min:0',
            'rate' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $shippingZone->rates()->create($validated);

        return back()->with('success', 'Shipping rate created successfully.');
    }

    public function update(Request $request, ShippingZone $shippingZone, ShippingRate $shippingRate)
    {
        $validated = $request->validate([
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'name' => 'nullable|string|max:255',
            'condition_type' => 'required|in:weight,price',
            'min_condition' => 'required|numeric|min:0',
            'max_condition' => 'nullable|numeric|min:0',
            'rate' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $shippingRate->update($validated);

        return back()->with('success', 'Shipping rate updated successfully.');
    }

    public function destroy(ShippingZone $shippingZone, ShippingRate $shippingRate)
    {
        $shippingRate->delete();
        return back()->with('success', 'Shipping rate deleted successfully.');
    }
}
