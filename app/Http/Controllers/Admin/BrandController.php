<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Display a listing of the brands.
     */
    public function index(Request $request)
    {
        $query = Brand::withCount('products');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('origin_country', 'like', "%{$search}%")
                  ->orWhere('website', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'featured') {
                $query->where('is_featured', true);
            }
        }

        $brands = $query->latest()->paginate(25)->withQueryString();

        $stats = [
            'total' => Brand::count(),
            'active' => Brand::where('is_active', true)->count(),
            'featured' => Brand::where('is_featured', true)->count(),
            'with_products' => Brand::has('products')->count(),
        ];

        return view('admin.brands.index', compact('brands', 'stats'));
    }

    /**
     * Show the form for creating a new brand.
     */
    public function create()
    {
        return view('admin.brands.create');
    }

    /**
     * Store a newly created brand in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'logo_url' => 'nullable|string|url|max:2048',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'origin_country' => 'nullable|string|max:100',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        // Generate unique slug
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Brand::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;

        // Logo handling
        if ($request->hasFile('logo_file')) {
            $path = $request->file('logo_file')->store('brands', 'public');
            $validated['logo'] = '/storage/' . $path;
        } elseif (!empty($validated['logo_url'])) {
            $validated['logo'] = $validated['logo_url'];
        } else {
            $validated['logo'] = null;
        }
        unset($validated['logo_url'], $validated['logo_file']);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active', true);

        $brand = Brand::create($validated);

        return redirect()->route('admin.brands.index')->with('success', "Brand '{$brand->name}' created successfully.");
    }

    /**
     * Show the form for editing the specified brand.
     */
    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * Update the specified brand in storage.
     */
    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'logo_url' => 'nullable|string|url|max:2048',
            'remove_logo' => 'nullable|boolean',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'origin_country' => 'nullable|string|max:100',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        // Unique slug updating if name changed
        if ($brand->name !== $validated['name']) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Brand::where('slug', $slug)->where('id', '!=', $brand->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        // Logo handling
        if ($request->boolean('remove_logo')) {
            $validated['logo'] = null;
        } elseif ($request->hasFile('logo_file')) {
            $path = $request->file('logo_file')->store('brands', 'public');
            $validated['logo'] = '/storage/' . $path;
        } elseif (!empty($validated['logo_url'])) {
            $validated['logo'] = $validated['logo_url'];
        }
        unset($validated['logo_url'], $validated['logo_file'], $validated['remove_logo']);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        $brand->update($validated);

        return redirect()->route('admin.brands.index')->with('success', "Brand '{$brand->name}' updated successfully.");
    }

    /**
     * Remove the specified brand from storage.
     */
    public function destroy($id)
    {
        $brand = Brand::withCount('products')->findOrFail($id);

        if ($brand->products_count > 0) {
            // Nullify brand_id on associated products
            $brand->products()->update(['brand_id' => null]);
        }

        $brand->delete();

        return redirect()->route('admin.brands.index')->with('success', "Brand '{$brand->name}' deleted successfully.");
    }

    /**
     * Toggle brand active status.
     */
    public function toggle($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->is_active = !$brand->is_active;
        $brand->save();

        $statusText = $brand->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Brand '{$brand->name}' {$statusText}.");
    }
}
