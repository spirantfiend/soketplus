<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a hierarchical listing of all categories (unlimited nesting).
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        if ($search) {
            $categories = Category::with('parent')
                ->withCount('products')
                ->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orderBy('display_order')
                ->paginate(30);

            $isFiltered = true;
            return view('admin.categories.index', compact('categories', 'isFiltered', 'search'));
        }

        // Load root categories with unlimited recursive descendants
        $rootCategories = Category::whereNull('parent_id')
            ->with(['childrenRecursive', 'products'])
            ->withCount('products')
            ->orderBy('display_order')
            ->get();

        $totalCategoriesCount = Category::count();
        $isFiltered = false;

        return view('admin.categories.index', compact('rootCategories', 'totalCategoriesCount', 'isFiltered'));
    }

    /**
     * Show the form for creating a new category or subcategory.
     */
    public function create(Request $request)
    {
        $selectedParentId = $request->query('parent_id');
        $allCategories = Category::orderBy('name')->get();

        return view('admin.categories.create', compact('allCategories', 'selectedParentId'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'image_url' => 'nullable|string|url|max:2048',
            'display_order' => 'nullable|integer|min:0',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'attributes_schema' => 'nullable|string', // JSON from frontend
        ]);

        // Unique slug generation
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;

        // Image handling (upload or external URL)
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $validated['image'] = '/storage/' . $path;
        } elseif (!empty($validated['image_url'])) {
            $validated['image'] = $validated['image_url'];
        }
        unset($validated['image_url']);

        $validated['display_order'] = $validated['display_order'] ?? 0;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active', true);

        if (isset($validated['attributes_schema'])) {
            $validated['attributes_schema'] = json_decode($validated['attributes_schema'], true);
        }

        $category = Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', "Category '{$category->name}' created successfully.");
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        // Prevent selecting self or any descendant as parent to prevent circular trees!
        $forbiddenIds = array_merge([$category->id], $category->getAllDescendantIds());
        $eligibleParents = Category::whereNotIn('id', $forbiddenIds)->orderBy('name')->get();

        return view('admin.categories.edit', compact('category', 'eligibleParents'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        // Disallow setting parent_id to itself or descendants
        $forbiddenIds = array_merge([$category->id], $category->getAllDescendantIds());

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($forbiddenIds) {
                    if ($value && in_array((int)$value, $forbiddenIds, true)) {
                        $fail('A category cannot be its own parent or a descendant of itself.');
                    }
                }
            ],
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'image_url' => 'nullable|string|url|max:2048',
            'remove_image' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'attributes_schema' => 'nullable|string', // JSON from frontend
        ]);

        // Slug update if name changed
        if ($category->name !== $validated['name']) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        // Image Handling
        if ($request->boolean('remove_image')) {
            $validated['image'] = null;
        } elseif ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $validated['image'] = '/storage/' . $path;
        } elseif (!empty($validated['image_url'])) {
            $validated['image'] = $validated['image_url'];
        }
        unset($validated['image_url'], $validated['remove_image']);

        $validated['display_order'] = $validated['display_order'] ?? 0;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        
        if (isset($validated['attributes_schema'])) {
            $validated['attributes_schema'] = json_decode($validated['attributes_schema'], true);
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', "Category '{$category->name}' updated successfully.");
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy($id)
    {
        $category = Category::with(['childrenRecursive', 'products'])->findOrFail($id);

        // Check if has children or products
        $hasChildren = $category->children()->exists();
        $hasProducts = $category->products()->exists();

        if ($hasChildren) {
            // Re-assign direct children to this category's parent (prevent orphan breaks) or delete them
            $category->children()->update(['parent_id' => $category->parent_id]);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', "Category '{$category->name}' deleted successfully (subcategories relocated).");
    }
}
