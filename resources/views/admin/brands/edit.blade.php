@extends('layouts.admin')

@section('page_title', 'Edit Brand: ' . $brand->name)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Edit Brand: {{ $brand->name }}</h2>
            <p class="text-xs text-slate-500">Update logo, origins, official website, status, and SEO meta tags.</p>
        </div>
        <a href="{{ route('admin.brands.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
            &larr; Back to Brands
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

    <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf
        @method('PUT')

        <!-- 1. Brand Identity -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="shield" class="w-4 h-4 text-electric-600"></i>
                <span>Brand Identity & Details</span>
            </h3>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Brand Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $brand->name) }}" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-electric-500 text-slate-900">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Country of Origin</label>
                    <input type="text" name="origin_country" value="{{ old('origin_country', $brand->origin_country) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="e.g. Japan, Germany">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Official Website</label>
                    <input type="url" name="website" value="{{ old('website', $brand->website) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="https://www.brand.com">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Description / About Brand</label>
                <textarea name="description" rows="3" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-electric-500 text-slate-900">{{ old('description', $brand->description) }}</textarea>
            </div>
        </div>

        <!-- 2. Logo Upload / URL -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="image" class="w-4 h-4 text-emerald-600"></i>
                <span>Brand Logo</span>
            </h3>

            @if($brand->logo)
                <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-2xl border border-slate-200">
                    <div class="w-14 h-14 rounded-xl bg-white border border-slate-200 p-1 flex items-center justify-center">
                        <img loading="lazy" src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" class="max-w-full max-h-full object-contain">
                    </div>
                    <div>
                        <div class="font-bold text-slate-800">Current Logo</div>
                        <div class="text-[10px] text-slate-400 font-mono break-all">{{ $brand->logo }}</div>
                        <label class="inline-flex items-center gap-1.5 mt-1 cursor-pointer text-rose-600 hover:text-rose-700 font-bold">
                            <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300">
                            <span>Remove current logo</span>
                        </label>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Upload New Logo Image</label>
                    <input type="file" name="logo_file" accept="image/*" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Or Logo Image URL</label>
                    <input type="url" name="logo_url" placeholder="https://..." class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900">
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
                <input type="text" name="seo_title" value="{{ old('seo_title', $brand->seo_title) }}" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="Meta title for Google search results">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">SEO Meta Description</label>
                <textarea name="seo_description" rows="2" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-900" placeholder="Meta description snippet for search engines">{{ old('seo_description', $brand->seo_description) }}</textarea>
            </div>
        </div>

        <!-- 4. Publishing & Status -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center gap-6">
                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active) ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded border-slate-300">
                    <span>Active in Store & Catalog Filter</span>
                </label>

                <label class="flex items-center gap-2.5 cursor-pointer font-bold text-slate-800">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $brand->is_featured) ? 'checked' : '' }} class="w-4 h-4 text-amber-500 rounded border-slate-300">
                    <span>Feature on Homepage Brand Showcase</span>
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.brands.index') }}" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-100 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-3 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold shadow-md hover:shadow-lg transition">
                Update Brand Profile
            </button>
        </div>
    </form>
</div>
@endsection
