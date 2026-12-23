@extends('layouts.admin')

@section('title', 'Edit Post')

@section('page_header')
<div class="flex items-center gap-4">
    <a href="{{ route('admin.blog.index') }}" class="p-2 text-slate-400 hover:text-electric-600 hover:bg-electric-50 rounded-lg transition">
        <i data-lucide="arrow-left" class="w-5 h-5"></i>
    </a>
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Edit Post</h1>
        <p class="text-sm text-slate-500 mt-1">Update blog post content</p>
    </div>
</div>
@endsection

@section('content')
<form action="{{ route('admin.blog.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-6">
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Post Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                    @error('title') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Content</label>
                    <textarea name="content" rows="15" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500 font-mono">{{ old('content', $post->content) }}</textarea>
                    <p class="text-xs text-slate-500">HTML is supported.</p>
                    @error('content') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- SEO Settings -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-6">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">SEO Optimization</h3>
                
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Meta Description</label>
                    <textarea name="meta_description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">{{ old('meta_description', $post->meta_description) }}</textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Meta Keywords</label>
                    <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $post->meta_keywords) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                </div>
            </div>
        </div>

        <!-- Sidebar Options -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-6">
                
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Publish Status</label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                        <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="scheduled" {{ old('status', $post->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Publish Date</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                </div>

            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-6">
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Featured Image</label>
                    @if($post->featured_image)
                        <div class="mb-2">
                            <img loading="lazy" src="{{ asset($post->featured_image) }}" class="h-24 w-full object-cover rounded border border-slate-200">
                        </div>
                    @endif
                    <input type="file" name="featured_image" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-electric-50 file:text-electric-700 hover:file:bg-electric-100">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Category</label>
                    <input type="text" name="category" value="{{ old('category', $post->category) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">Tags</label>
                    <input type="text" name="tags" value="{{ old('tags', implode(', ', (array) $post->tags)) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                    <p class="text-xs text-slate-500">Comma separated</p>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-900">URL Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                    @error('slug') <p class="text-xs text-rose-500 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 bg-electric-600 hover:bg-electric-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-electric-600/20">
                Update Post
            </button>
        </div>
    </div>
</form>
@endsection
