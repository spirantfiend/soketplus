@extends('layouts.app')

@section('title', 'Blog | Soket Plus')
@section('meta_description', 'Latest news, tips, and insights from Soket Plus on electrical systems and products.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">News & Updates</span>
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight mt-2">Soket Plus Blog</h1>
        <p class="text-slate-500 mt-4">Industry insights, electrical tips, and the latest announcements from Soket Plus.</p>
    </div>

    @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <a href="{{ route('blog.show', $post->slug) }}" class="group bg-white rounded-3xl border border-slate-200 overflow-hidden hover:border-electric-500 hover:shadow-xl transition-all duration-300 flex flex-col">
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden relative">
                    @if($post->featured_image)
                        <img loading="lazy" src="{{ asset($post->featured_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $post->title }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <i data-lucide="image" class="w-12 h-12"></i>
                        </div>
                    @endif
                    @if($post->category)
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 bg-white/90 backdrop-blur-sm rounded-lg text-[10px] font-bold uppercase tracking-wider text-electric-600 shadow-xs">
                                {{ $post->category }}
                            </span>
                        </div>
                    @endif
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h2 class="text-xl font-bold text-slate-900 group-hover:text-electric-600 transition leading-tight">{{ $post->title }}</h2>
                    <p class="text-sm text-slate-500 mt-3 flex-1 line-clamp-3">
                        {{ Str::limit(strip_tags($post->content), 120) }}
                    </p>
                    <div class="flex items-center justify-between mt-6 pt-4 border-t border-slate-100 text-xs text-slate-400 font-medium">
                        <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> {{ $post->published_at->format('M d, Y') }}</span>
                        <span class="text-electric-600 font-bold flex items-center gap-1">Read Post <i data-lucide="arrow-right" class="w-3 h-3 group-hover:translate-x-1 transition-transform"></i></span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        <div class="mt-12 flex justify-center">
            {{ $posts->links() }}
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-3xl border border-slate-200">
            <i data-lucide="file-text" class="w-12 h-12 text-slate-300 mx-auto mb-4"></i>
            <h3 class="text-lg font-bold text-slate-900">No posts found</h3>
            <p class="text-sm text-slate-500 mt-1">Check back later for new articles.</p>
        </div>
    @endif

</div>
@endsection
