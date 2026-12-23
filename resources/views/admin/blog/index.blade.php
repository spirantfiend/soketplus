@extends('layouts.admin')

@section('title', 'Blog Posts')

@section('page_header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Blog Posts</h1>
        <p class="text-sm text-slate-500 mt-1">Manage articles, news, and guides</p>
    </div>
    <a href="{{ route('admin.blog.create') }}" class="px-5 py-2.5 bg-electric-600 hover:bg-electric-700 text-white text-sm font-bold rounded-xl transition flex items-center gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Write Post</span>
    </a>
</div>
@endsection

@section('content')
<div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 font-bold">Image</th>
                    <th class="px-6 py-4 font-bold">Title</th>
                    <th class="px-6 py-4 font-bold">Category</th>
                    <th class="px-6 py-4 font-bold">Status</th>
                    <th class="px-6 py-4 font-bold">Date</th>
                    <th class="px-6 py-4 font-bold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($posts as $post)
                <tr class="hover:bg-slate-50 transition group">
                    <td class="px-6 py-4">
                        @if($post->featured_image)
                            <img loading="lazy" src="{{ asset($post->featured_image) }}" class="h-12 w-16 object-cover rounded shadow-sm border border-slate-200" alt="Cover">
                        @else
                            <div class="h-12 w-16 bg-slate-100 rounded border border-slate-200 flex items-center justify-center text-slate-400">
                                <i data-lucide="image" class="w-5 h-5"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ $post->title }}</div>
                        <div class="text-[10px] text-slate-500 mt-1 uppercase">{{ $post->slug }}</div>
                    </td>
                    <td class="px-6 py-4">
                        {{ $post->category ?: 'Uncategorized' }}
                    </td>
                    <td class="px-6 py-4">
                        @if($post->status === 'published')
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Published</span>
                        @elseif($post->status === 'scheduled')
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">Scheduled</span>
                        @else
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">Draft</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-500">
                        @if($post->published_at)
                            {{ $post->published_at->format('M d, Y h:ia') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.blog.edit', $post) }}" class="p-2 text-slate-400 hover:text-electric-600 hover:bg-electric-50 rounded-lg transition" title="Edit Post">
                                <i data-lucide="edit-2" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete Post">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center space-y-3">
                            <i data-lucide="file-text" class="w-8 h-8 text-slate-300"></i>
                            <p>No blog posts written yet.</p>
                            <a href="{{ route('admin.blog.create') }}" class="text-electric-600 font-bold hover:underline">Write your first post</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $posts->links() }}
    </div>
</div>
@endsection
