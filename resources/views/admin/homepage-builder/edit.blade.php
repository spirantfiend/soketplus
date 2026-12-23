@extends('layouts.admin')

@section('title', 'Edit Homepage Section')

@section('page_header')
<div class="flex items-center gap-4">
    <a href="{{ route('admin.homepage-builder.index') }}" class="p-2 text-slate-400 hover:text-electric-600 hover:bg-electric-50 rounded-lg transition">
        <i data-lucide="arrow-left" class="w-5 h-5"></i>
    </a>
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Edit Section</h1>
        <p class="text-sm text-slate-500 mt-1">Update the content and settings for this homepage section</p>
    </div>
</div>
@endsection

@section('content')
<form action="{{ route('admin.homepage-builder.update', $section) }}" method="POST" enctype="multipart/form-data" class="max-w-4xl space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs space-y-6">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">Section Type <span class="text-rose-500">*</span></label>
                <select name="section_type" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                    <option value="">Select a type...</option>
                    @foreach($sectionTypes as $val => $label)
                        <option value="{{ $val }}" {{ old('section_type', $section->section_type) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('section_type') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">Sort Order <span class="text-rose-500">*</span></label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                <p class="text-xs text-slate-500">Lower numbers appear first on the page.</p>
                @error('sort_order') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-900">Title</label>
            <input type="text" name="title" value="{{ old('title', $section->title) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
            @error('title') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-900">Subtitle</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $section->subtitle) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
            @error('subtitle') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-900">Image / Banner</label>
            @if($section->image)
                <div class="mb-3">
                    <img loading="lazy" src="{{ asset($section->image) }}" class="h-24 rounded-lg border border-slate-200 object-cover" alt="Current Image">
                </div>
            @endif
            <input type="file" name="image" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-electric-50 file:text-electric-700 hover:file:bg-electric-100">
            <p class="text-xs text-slate-500">Leave empty to keep current image. Recommended for Hero Banners and Promotional Banners.</p>
            @error('image') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-900">Target Link URL</label>
            <input type="url" name="link" value="{{ old('link', $section->link) }}" placeholder="https://" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
            <p class="text-xs text-slate-500">Where should this section/banner link to?</p>
            @error('link') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4 border-t border-slate-100">
            <label class="flex items-center gap-3 cursor-pointer group">
                <div class="relative flex items-center justify-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $section->is_active) ? 'checked' : '' }} class="peer sr-only">
                    <div class="w-10 h-6 bg-slate-200 rounded-full peer peer-checked:bg-electric-600 transition-colors"></div>
                    <div class="absolute left-1 w-4 h-4 bg-white rounded-full transition-transform peer-checked:translate-x-4 shadow-sm"></div>
                </div>
                <div class="space-y-0.5">
                    <div class="text-sm font-bold text-slate-900">Enable Section</div>
                    <div class="text-xs text-slate-500">Make this section visible on the storefront homepage</div>
                </div>
            </label>
        </div>

    </div>

    <div class="flex items-center justify-end gap-4">
        <a href="{{ route('admin.homepage-builder.index') }}" class="px-6 py-3 text-sm font-bold text-slate-600 hover:text-slate-900 transition">Cancel</a>
        <button type="submit" class="px-8 py-3 bg-electric-600 hover:bg-electric-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-electric-600/20">
            Update Section
        </button>
    </div>
</form>
@endsection
