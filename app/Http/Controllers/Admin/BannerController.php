<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('sort_order')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'desktop_image' => 'nullable|image|max:2048',
            'mobile_image' => 'nullable|image|max:2048',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'boolean',
            'sort_order' => 'integer'
        ]);

        if ($request->hasFile('desktop_image')) {
            $validated['desktop_image'] = '/storage/' . $request->file('desktop_image')->store('banners', 'public');
        }

        if ($request->hasFile('mobile_image')) {
            $validated['mobile_image'] = '/storage/' . $request->file('mobile_image')->store('banners', 'public');
        }

        Banner::create($validated);

        return redirect()->route('admin.banners.index')->with('success', 'Banner created successfully.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'desktop_image' => 'nullable|image|max:2048',
            'mobile_image' => 'nullable|image|max:2048',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'boolean',
            'sort_order' => 'integer'
        ]);

        if ($request->hasFile('desktop_image')) {
            if ($banner->desktop_image) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $banner->desktop_image));
            }
            $validated['desktop_image'] = '/storage/' . $request->file('desktop_image')->store('banners', 'public');
        }

        if ($request->hasFile('mobile_image')) {
            if ($banner->mobile_image) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $banner->mobile_image));
            }
            $validated['mobile_image'] = '/storage/' . $request->file('mobile_image')->store('banners', 'public');
        }

        $banner->update($validated);

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully.');
    }
    
    public function toggle(Banner $banner)
    {
        $banner->update(['status' => !$banner->status]);
        return back()->with('success', 'Banner status toggled successfully.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->desktop_image) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $banner->desktop_image));
        }
        if ($banner->mobile_image) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $banner->mobile_image));
        }
        
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully.');
    }
}
