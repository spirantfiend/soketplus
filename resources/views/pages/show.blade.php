@extends('layouts.app')

@section('title', ($page->meta_title ?: $page->title) . ' — Soket Plus')
@section('meta_description', $page->meta_description ?: Str::limit(strip_tags($page->content), 160))

@section('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "WebPage",
  "name": "{{ addslashes($page->title) }}",
  "description": "{{ addslashes($page->meta_description ?: Str::limit(strip_tags($page->content), 160)) }}",
  "url": "{{ url()->current() }}"
}
</script>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Breadcrumbs -->
    <nav class="flex text-xs text-slate-500 items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-electric-600">Home</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
        <span class="font-bold text-slate-800">{{ $page->title }}</span>
    </nav>

    <!-- Page Header -->
    <div class="space-y-2 border-b border-slate-200 pb-6">
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
            {{ $page->title }}
        </h1>
        <p class="text-xs text-slate-400">
            Last updated: {{ $page->updated_at->format('F d, Y') }} &bull; Official Soket Plus Documentation
        </p>
    </div>

    <!-- Page Content Body -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-xs prose prose-slate max-w-none text-xs sm:text-sm leading-relaxed text-slate-700 space-y-4">
        @if(strip_tags($page->content) !== $page->content)
            {!! $page->content !!}
        @else
            {!! nl2br(e($page->content)) !!}
        @endif
    </div>

</div>
@endsection
