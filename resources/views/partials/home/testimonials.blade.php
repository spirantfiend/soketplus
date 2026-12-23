@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

<section class="bg-slate-900 py-16 sm:py-24 text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-12">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold text-flare-400 uppercase tracking-wider">{{ $section->subtitle ?? 'Real Reviews' }}</span>
            <h2 class="text-2xl sm:text-4xl font-black tracking-tight mt-2">{{ $section->title ?? 'What Our Customers Say' }}</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($customerReviews as $review)
                <div class="bg-slate-800/80 backdrop-blur border border-slate-700 p-6 rounded-3xl relative">
                    <div class="absolute -top-4 -right-4 w-12 h-12 bg-slate-700 rounded-full flex items-center justify-center border-4 border-slate-900">
                        <i data-lucide="quote" class="w-5 h-5 text-flare-400"></i>
                    </div>
                    <div class="flex items-center gap-1 text-flare-400 mb-4">
                        @for($i=0; $i<$review->rating; $i++)
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        @endfor
                    </div>
                    <p class="text-sm text-slate-300 italic mb-6">"{{ Str::limit($review->comment, 120) }}"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-sm font-bold text-white">
                            {{ substr($review->user->name ?? 'C', 0, 1) }}
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">{{ $review->user->name ?? 'Verified Buyer' }}</div>
                            <div class="text-[10px] text-slate-400">On: {{ $review->product->name ?? 'Soket Plus Product' }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
