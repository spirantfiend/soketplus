<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageSectionController extends Controller
{
    public function index()
    {
        $sections = HomepageSection::orderBy('sort_order', 'asc')->get();
        return view('admin.homepage-builder.index', compact('sections'));
    }

    public function create()
    {
        $sectionTypes = [
            'hero_banner' => 'Hero Banner',
            'category_section' => 'Category Section',
            'featured_products' => 'Featured Products',
            'best_sellers' => 'Best Sellers',
            'new_arrivals' => 'New Arrivals',
            'flash_sale' => 'Flash Sale',
            'brands' => 'Brands',
            'testimonials' => 'Testimonials',
            'blog_section' => 'Blog Section',
            'promo_banner' => 'Promotional Banner'
        ];
        return view('admin.homepage-builder.create', compact('sectionTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_type' => 'required|string',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'link' => 'nullable|string|max:255',
            'sort_order' => 'required|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('homepage', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        HomepageSection::create($validated);

        return redirect()->route('admin.homepage-builder.index')->with('success', 'Section created successfully.');
    }

    public function edit(HomepageSection $homepage_builder)
    {
        $section = $homepage_builder;
        $sectionTypes = [
            'hero_banner' => 'Hero Banner',
            'category_section' => 'Category Section',
            'featured_products' => 'Featured Products',
            'best_sellers' => 'Best Sellers',
            'new_arrivals' => 'New Arrivals',
            'flash_sale' => 'Flash Sale',
            'brands' => 'Brands',
            'testimonials' => 'Testimonials',
            'blog_section' => 'Blog Section',
            'promo_banner' => 'Promotional Banner'
        ];
        return view('admin.homepage-builder.edit', compact('section', 'sectionTypes'));
    }

    public function update(Request $request, HomepageSection $homepage_builder)
    {
        $section = $homepage_builder;
        $validated = $request->validate([
            'section_type' => 'required|string',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'link' => 'nullable|string|max:255',
            'sort_order' => 'required|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($section->image && file_exists(public_path($section->image))) {
                unlink(public_path($section->image));
            }
            $path = $request->file('image')->store('homepage', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $section->update($validated);

        return redirect()->route('admin.homepage-builder.index')->with('success', 'Section updated successfully.');
    }

    public function destroy(HomepageSection $homepage_builder)
    {
        $section = $homepage_builder;
        if ($section->image && file_exists(public_path($section->image))) {
            unlink(public_path($section->image));
        }
        $section->delete();
        return redirect()->route('admin.homepage-builder.index')->with('success', 'Section deleted.');
    }
}
