@extends('layouts.admin')

@section('page_title', 'Edit Category: ' . $category->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Edit Category: {{ $category->name }}</h2>
            <p class="text-xs text-slate-500">Configure parent hierarchy, icon, image, display order, and SEO tags.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
            &larr; Back to Categories
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-2xl">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf
        @method('PUT')

        <!-- 1. General & Hierarchy -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="layers" class="w-4 h-4 text-electric-600"></i>
                <span>Category Details & Unlimited Hierarchy</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Category Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-electric-500 text-slate-900">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Parent Category (Unlimited Nesting)</label>
                    <select name="parent_id" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-electric-500 text-slate-900">
                        <option value="">&mdash; None (Top-Level Root Category) &mdash;</option>
                        @foreach($eligibleParents as $p)
                            <option value="{{ $p->id }}" {{ (old('parent_id', $category->parent_id) == $p->id) ? 'selected' : '' }}>
                                {{ $p->hierarchical_name ?? $p->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1">Circular hierarchy is automatically prevented.</p>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-electric-500 text-slate-900">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Lucide Icon Name</label>
                    <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="e.g. zap, power, shield">
                    <p class="text-[10px] text-slate-400 mt-1">Accepts any standard Lucide icon name.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Sort Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', $category->display_order) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
                </div>
            </div>
        </div>

        <!-- 2. Category Media / Image -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="image" class="w-4 h-4 text-emerald-600"></i>
                <span>Category Image Banner / Thumbnail</span>
            </h3>

            @if($category->image)
                <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-2xl border border-slate-200">
                    <img loading="lazy" src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                    <div>
                        <div class="font-bold text-slate-800">Current Image</div>
                        <div class="text-[10px] text-slate-400 font-mono break-all">{{ $category->image }}</div>
                        <label class="inline-flex items-center gap-1.5 mt-1 cursor-pointer text-rose-600 hover:text-rose-700 font-bold">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300">
                            <span>Remove this image</span>
                        </label>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Upload New Image File</label>
                    <input type="file" name="image" accept="image/*" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Or External Image URL</label>
                    <input type="url" name="image_url" placeholder="https://..." class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
                </div>
            </div>
        </div>

        <!-- 3. SEO Optimization -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="globe" class="w-4 h-4 text-indigo-600"></i>
                <span>Search Engine Optimization (SEO)</span>
            </h3>

            <div>
                <label class="block font-bold text-slate-700 mb-1">SEO Meta Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $category->seo_title) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="Meta title for Google search results">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">SEO Meta Description</label>
                <textarea name="seo_description" rows="2" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="Meta description for search engine listing">{{ old('seo_description', $category->seo_description) }}</textarea>
            </div>
        </div>

        <!-- 3.5 Dynamic Attribute Schema -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4" x-data="{
            schema: {{ json_encode(old('attributes_schema') ? json_decode(old('attributes_schema')) : ($category->attributes_schema ?? [])) }},
            addAttribute() { this.schema.push({ name: '', type: 'text', options: '', is_required: false }); },
            removeAttribute(index) { this.schema.splice(index, 1); }
        }">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <i data-lucide="list" class="w-4 h-4 text-purple-600"></i>
                    <span>Product Specification Attributes (Schema)</span>
                </h3>
                <button type="button" @click="addAttribute()" class="px-3 py-1.5 bg-purple-100 text-purple-700 hover:bg-purple-200 rounded-lg font-bold text-xs transition">
                    + Add Attribute
                </button>
            </div>
            
            <p class="text-[10px] text-slate-500">Define the exact technical specifications that products in this category should have (e.g. Voltage, Current, Material). This enforces a structured specification sheet across all products instead of hardcoding columns.</p>

            <input type="hidden" name="attributes_schema" :value="JSON.stringify(schema)">

            <div class="space-y-3 pt-2">
                <template x-for="(attr, index) in schema" :key="index">
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex flex-col md:flex-row items-start gap-4">
                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-4 gap-3 w-full">
                            <div class="sm:col-span-1">
                                <label class="block text-[10px] font-bold text-slate-700 mb-1">Attribute Name</label>
                                <input type="text" x-model="attr.name" class="w-full p-2 bg-white border border-slate-200 rounded-lg text-xs" placeholder="e.g. Current Rating">
                            </div>
                            <div class="sm:col-span-1">
                                <label class="block text-[10px] font-bold text-slate-700 mb-1">Field Type</label>
                                <select x-model="attr.type" class="w-full p-2 bg-white border border-slate-200 rounded-lg text-xs">
                                    <option value="text">Text (Short)</option>
                                    <option value="number">Number</option>
                                    <option value="select">Select Dropdown</option>
                                    <option value="boolean">Yes/No (Boolean)</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-700 mb-1">Options (Comma separated for Select type)</label>
                                <input type="text" x-model="attr.options" x-bind:disabled="attr.type !== 'select'" class="w-full p-2 bg-white border border-slate-200 rounded-lg text-xs disabled:opacity-50" placeholder="e.g. 10A, 13A, 16A, 20A">
                            </div>
                        </div>
                        <div class="flex flex-row md:flex-col gap-3 items-center justify-center md:pt-4">
                            <label class="flex items-center gap-1 cursor-pointer">
                                <input type="checkbox" x-model="attr.is_required" class="w-3.5 h-3.5 text-purple-600 rounded">
                                <span class="text-[10px] font-bold text-slate-600">Required</span>
                            </label>
                            <button type="button" @click="removeAttribute(index)" class="text-rose-500 hover:text-rose-700 text-[11px] font-bold px-2 py-1 bg-rose-50 rounded-md">
                                Remove
                            </button>
                        </div>
                    </div>
                </template>
                <div x-show="schema.length === 0" class="text-center py-6 text-slate-400 text-xs italic bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    No custom attributes defined. Products in this category will not have a structured specification schema.
                </div>
            </div>
        </div>

        <!-- 4. Publishing & Status -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center gap-6">
                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded border-slate-300">
                    <span>Active in Storefront & Catalog</span>
                </label>

                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $category->is_featured) ? 'checked' : '' }} class="w-4 h-4 text-amber-500 rounded border-slate-300">
                    <span>Feature on Homepage Showcase</span>
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.categories.index') }}" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-100 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-3 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold shadow-md hover:shadow-lg transition">
                Update Category
            </button>
        </div>
    </form>
</div>
@endsection
