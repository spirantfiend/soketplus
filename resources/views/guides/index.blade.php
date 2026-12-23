@extends('layouts.app')

@section('title', 'Electrical Guides & Technical Knowledge Base — Soket Plus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-electric-950 to-slate-900 rounded-3xl p-8 sm:p-12 text-white border border-slate-800 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2 max-w-xl">
            <span class="text-xs font-bold text-electric-400 uppercase tracking-wider">Electrical Knowledge Base</span>
            <h1 class="text-2xl sm:text-4xl font-black tracking-tight">Engineering Guides & Safety Tutorials</h1>
            <p class="text-xs sm:text-sm text-slate-300">Authored by certified electrical engineers to assist with residential wiring calculations, circuit breaker selection, and compliance standards.</p>
        </div>
        <a href="{{ route('shop.index') }}" class="px-6 py-3.5 bg-flare-600 hover:bg-flare-700 text-white rounded-2xl font-bold text-xs uppercase tracking-wider transition flex items-center gap-2 flex-shrink-0 shadow-lg shadow-flare-600/30">
            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
            <span>Browse Product Catalog</span>
        </a>
    </div>

    <!-- Guides Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($guides as $guide)
            <article class="bg-white rounded-3xl border border-slate-200 p-6 flex flex-col justify-between hover:shadow-lg transition space-y-4">
                <div class="space-y-2">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-electric-50 text-electric-700 uppercase">
                        {{ $guide->category }}
                    </span>
                    <h3 class="text-base font-bold text-slate-900 hover:text-electric-600 transition">
                        <a href="{{ route('guides.show', $guide->slug) }}">
                            {{ $guide->title }}
                        </a>
                    </h3>
                    <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                        {{ $guide->summary }}
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                    <span>{{ $guide->reading_time_minutes }} min read</span>
                    <a href="{{ route('guides.show', $guide->slug) }}" class="font-bold text-electric-600 hover:text-electric-800 flex items-center gap-1">
                        Read Guide <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    <div class="pt-4">
        {{ $guides->links() }}
    </div>

</div>
@endsection
