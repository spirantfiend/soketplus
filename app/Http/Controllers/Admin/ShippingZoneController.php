<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingZone;
use Illuminate\Http\Request;

class ShippingZoneController extends Controller
{
    public function index()
    {
        $zones = ShippingZone::withCount('rates')->get();
        return view('admin.shipping_zones.index', compact('zones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:shipping_zones',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        ShippingZone::create($validated);

        return back()->with('success', 'Shipping zone created successfully.');
    }

    public function update(Request $request, ShippingZone $shippingZone)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:shipping_zones,name,' . $shippingZone->id,
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $shippingZone->update($validated);

        return back()->with('success', 'Shipping zone updated successfully.');
    }

    public function destroy(ShippingZone $shippingZone)
    {
        $shippingZone->delete();
        return back()->with('success', 'Shipping zone deleted successfully.');
    }
}
