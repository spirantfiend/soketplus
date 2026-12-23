@extends('layouts.app')

@section('title', $guide->title . ' — Soket Plus Engineering Guide')
@section('meta_description', Str::limit(strip_tags($guide->summary ?: $guide->content), 160))
@section('og_type', 'article')

@section('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "TechArticle",
  "headline": "{{ addslashes($guide->title) }}",
  "description": "{{ addslashes($guide->summary) }}",
  "author": {
    "@type": "Organization",
    "name": "Soket Plus Engineering Desk",
    "url": "https://soketplus.com"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Soket Plus",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('images/logo.png') }}"
    }
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ route('guides.show', $guide->slug) }}"
  }
}
</script>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    
    <!-- Breadcrumbs -->
    <nav class="flex text-xs text-slate-500 items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-electric-600">Home</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
        <a href="{{ route('guides.index') }}" class="hover:text-electric-600">Electrical Guides</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
        <span class="font-bold text-slate-800 truncate max-w-xs">{{ $guide->title }}</span>
    </nav>

    <!-- Article Header -->
    <div class="space-y-3">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-electric-50 text-electric-700 uppercase tracking-wider">
            {{ $guide->category }}
        </span>
        <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
            {{ $guide->title }}
        </h1>
        <div class="flex items-center gap-4 text-xs text-slate-400 pt-1">
            <span>{{ $guide->reading_time_minutes }} Minute Read</span>
            <span>•</span>
            <span>Published by Soket Plus Engineering Desk</span>
        </div>
    </div>

    <!-- Article Content Body -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-xs prose prose-slate max-w-none text-xs sm:text-sm leading-relaxed text-slate-700 space-y-4">
        @if(strip_tags($guide->content) !== $guide->content)
            {!! $guide->content !!}
        @else
            {!! nl2br(e($guide->content)) !!}
        @endif
    </div>

    <!-- Catalog CTA at bottom -->
    <div class="bg-slate-900 text-white p-6 sm:p-8 rounded-3xl flex flex-col sm:flex-row items-center justify-between gap-4 border border-slate-800">
        <div class="space-y-1">
            <h3 class="text-base font-bold">Equip Your Installation With Authentic Soket Plus Products</h3>
            <p class="text-xs text-slate-400">Direct factory supply of Spirit Piano, Harmony Modular, and heavy electrical accessories.</p>
        </div>
        <a href="{{ route('shop.index') }}" class="px-5 py-2.5 bg-flare-600 hover:bg-flare-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 flex-shrink-0 shadow-lg shadow-flare-600/30">
            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
            <span>Browse All Products</span>
        </a>
    </div>

</div>
@endsection
