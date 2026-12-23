@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-electric-600 rounded-3xl p-8 sm:p-12 text-white relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8 shadow-xl shadow-electric-600/20">
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-black/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 max-w-2xl text-center md:text-left">
            <h2 class="text-3xl sm:text-4xl font-black tracking-tight mb-4">{{ $section->title ?? 'Special Contractor Discount' }}</h2>
            <p class="text-electric-100 text-lg">{{ $section->subtitle ?? 'Up to 20% off on bulk orders for certified contractors and builders.' }}</p>
        </div>
        
        <div class="relative z-10 flex-shrink-0">
            <a href="{{ $section->link ?? route('shop.index') }}" class="px-8 py-4 bg-white text-electric-600 hover:bg-slate-50 rounded-full font-black text-sm uppercase tracking-widest transition shadow-lg inline-flex items-center gap-2">
                <span>{{ $section->link ? 'Learn More' : 'Request Quote' }}</span>
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
        </div>
    </div>
</section>
