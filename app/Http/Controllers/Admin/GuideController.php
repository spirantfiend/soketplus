<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guide;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuideController extends Controller
{
    public function index(Request $request)
    {
        $query = Guide::latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        $guides = $query->paginate(12)->withQueryString();
        $categories = Guide::distinct()->pluck('category');

        return view('admin.guides.index', compact('guides', 'categories'));
    }

    public function create()
    {
        return view('admin.guides.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200|unique:guides,title',
            'category' => 'required|string|max:100',
            'reading_time_minutes' => 'required|integer|min:1|max:60',
            'summary' => 'required|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_published'] = $request->has('is_published');

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('guides', 'public');
            $validated['image'] = 'storage/' . $imagePath;
        }

        Guide::create($validated);

        return redirect()->route('admin.guides.index')->with('success', 'Electrical guide / blog article published successfully.');
    }

    public function edit(Guide $guide)
    {
        return view('admin.guides.edit', compact('guide'));
    }

    public function update(Request $request, Guide $guide)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200|unique:guides,title,' . $guide->id,
            'category' => 'required|string|max:100',
            'reading_time_minutes' => 'required|integer|min:1|max:60',
            'summary' => 'required|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_published'] = $request->has('is_published');

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('guides', 'public');
            $validated['image'] = 'storage/' . $imagePath;
        }

        $guide->update($validated);

        return redirect()->route('admin.guides.index')->with('success', 'Article updated successfully.');
    }

    public function toggle(Guide $guide)
    {
        $guide->update(['is_published' => !$guide->is_published]);
        $status = $guide->is_published ? 'published' : 'drafted';
        return back()->with('success', "Article '{$guide->title}' has been {$status}.");
    }

    public function destroy(Guide $guide)
    {
        $guide->delete();
        return back()->with('success', "Article '{$guide->title}' has been deleted.");
    }
}
