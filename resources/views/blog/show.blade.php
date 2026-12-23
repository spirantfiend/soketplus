@extends('layouts.app')

@section('title', $post->meta_title ?: ($post->title . ' | Soket Plus'))
@section('meta_description', $post->meta_description ?: Str::limit(strip_tags($post->content), 150))
@section('meta_keywords', $post->meta_keywords)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="mb-8">
        <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-electric-600 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Blog</span>
        </a>
    </div>

    <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
        @if($post->featured_image)
            <div class="w-full aspect-[21/9] bg-slate-100">
                <img loading="lazy" src="{{ asset($post->featured_image) }}" class="w-full h-full object-cover" alt="{{ $post->title }}">
            </div>
        @endif
        
        <div class="p-6 sm:p-10 lg:p-12">
            <header class="mb-10 text-center">
                @if($post->category)
                    <span class="inline-block px-3 py-1 mb-4 bg-electric-50 text-electric-700 rounded-lg text-xs font-bold uppercase tracking-wider">
                        {{ $post->category }}
                    </span>
                @endif
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-slate-900 tracking-tight leading-tight mb-6">
                    {{ $post->title }}
                </h1>
                <div class="flex items-center justify-center gap-4 text-sm text-slate-500 font-medium">
                    <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i> {{ $post->published_at->format('F d, Y') }}</span>
                    <span>•</span>
                    <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-4 h-4 text-slate-400"></i> {{ ceil(str_word_count(strip_tags($post->content)) / 200) }} min read</span>
                </div>
            </header>

            <div class="prose prose-slate prose-lg max-w-none prose-headings:font-black prose-headings:tracking-tight prose-a:text-electric-600 hover:prose-a:text-electric-700">
                {!! $post->content !!}
            </div>

            @if(!empty($post->tags))
                <div class="mt-12 pt-8 border-t border-slate-100">
                    <div class="flex flex-wrap gap-2">
                        @foreach($post->tags as $tag)
                            <span class="px-3 py-1 bg-slate-50 text-slate-600 border border-slate-200 rounded-lg text-xs font-medium">
                                #{{ $tag }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>
</div>
@endsection
