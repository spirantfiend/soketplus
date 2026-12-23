@extends('layouts.admin')

@section('title', 'Edit Banner')

@section('page_header')
<div class="flex items-center gap-4">
    <a href="{{ route('admin.banners.index') }}" class="p-2 text-slate-400 hover:text-electric-600 hover:bg-electric-50 rounded-lg transition">
        <i data-lucide="arrow-left" class="w-5 h-5"></i>
    </a>
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Edit Banner</h1>
        <p class="text-sm text-slate-500 mt-1">Update banner content and settings</p>
    </div>
</div>
@endsection

@section('content')
<form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="max-w-4xl space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs space-y-6">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">Title</label>
                <input type="text" name="title" value="{{ old('title', $banner->title) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                @error('title') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                @error('subtitle') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">Desktop Image</label>
                @if($banner->desktop_image)
                    <div class="mb-2">
                        <img loading="lazy" src="{{ asset($banner->desktop_image) }}" class="h-20 object-cover rounded border border-slate-200">
                    </div>
                @endif
                <input type="file" name="desktop_image" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-electric-50 file:text-electric-700 hover:file:bg-electric-100">
                @error('desktop_image') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">Mobile Image</label>
                @if($banner->mobile_image)
                    <div class="mb-2">
                        <img loading="lazy" src="{{ asset($banner->mobile_image) }}" class="h-20 object-cover rounded border border-slate-200">
                    </div>
                @endif
                <input type="file" name="mobile_image" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-electric-50 file:text-electric-700 hover:file:bg-electric-100">
                <p class="text-xs text-slate-500">Optional. Shown on small screens.</p>
                @error('mobile_image') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">Button Text</label>
                <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}" placeholder="e.g. Shop Now" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                @error('button_text') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">Button URL</label>
                <input type="url" name="button_url" value="{{ old('button_url', $banner->button_url) }}" placeholder="https://" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                @error('button_url') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">Start Date</label>
                <input type="datetime-local" name="start_date" value="{{ old('start_date', $banner->start_date ? $banner->start_date->format('Y-m-d\TH:i') : '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                @error('start_date') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">End Date</label>
                <input type="datetime-local" name="end_date" value="{{ old('end_date', $banner->end_date ? $banner->end_date->format('Y-m-d\TH:i') : '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                @error('end_date') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <label class="flex items-center gap-3 cursor-pointer group">
                <div class="relative flex items-center justify-center">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" name="status" value="1" {{ old('status', $banner->status) ? 'checked' : '' }} class="peer sr-only">
                    <div class="w-10 h-6 bg-slate-200 rounded-full peer peer-checked:bg-electric-600 transition-colors"></div>
                    <div class="absolute left-1 w-4 h-4 bg-white rounded-full transition-transform peer-checked:translate-x-4 shadow-sm"></div>
                </div>
                <div class="space-y-0.5">
                    <div class="text-sm font-bold text-slate-900">Enable Banner</div>
                    <div class="text-xs text-slate-500">Make this banner active</div>
                </div>
            </label>

            <div class="space-y-2 w-1/3">
                <label class="block text-sm font-bold text-slate-900">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
            </div>
        </div>

    </div>

    <div class="flex items-center justify-end gap-4">
        <a href="{{ route('admin.banners.index') }}" class="px-6 py-3 text-sm font-bold text-slate-600 hover:text-slate-900 transition">Cancel</a>
        <button type="submit" class="px-8 py-3 bg-electric-600 hover:bg-electric-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-electric-600/20">
            Update Banner
        </button>
    </div>
</form>
@endsection
