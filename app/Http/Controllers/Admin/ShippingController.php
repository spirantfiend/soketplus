<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShippingController extends Controller
{
    public function index()
    {
        $methods = ShippingMethod::orderBy('display_order')->get();
        return view('admin.shipping.index', compact('methods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'cost' => 'required|numeric|min:0',
            'estimated_delivery' => 'required|string|max:100',
            'min_order_free' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = Str::slug($validated['name']) . '_' . rand(100, 999);
        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = ShippingMethod::count() + 1;

        ShippingMethod::create($validated);

        return back()->with('success', "Shipping method '{$validated['name']}' has been added.");
    }

    public function update(Request $request, ShippingMethod $shipping)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'cost' => 'required|numeric|min:0',
            'estimated_delivery' => 'required|string|max:100',
            'min_order_free' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $shipping->update($validated);

        return back()->with('success', "Shipping method '{$shipping->name}' updated successfully.");
    }

    public function toggle(ShippingMethod $shipping)
    {
        $shipping->update(['is_active' => !$shipping->is_active]);
        $status = $shipping->is_active ? 'enabled' : 'disabled';
        return back()->with('success', "Shipping method '{$shipping->name}' has been {$status}.");
    }

    public function destroy(ShippingMethod $shipping)
    {
        $shipping->delete();
        return back()->with('success', "Shipping method '{$shipping->name}' deleted.");
    }
}
