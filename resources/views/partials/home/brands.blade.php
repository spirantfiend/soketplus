@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="text-center">
        <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">{{ $section->subtitle ?? 'Manufacturer Standards' }}</span>
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $section->title ?? 'Popular Brands & Certified Partners' }}</h2>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4 pt-4">
        @foreach($brands as $brand)
            <a href="{{ route('shop.brand', $brand->slug) }}" class="group bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-center aspect-square hover:border-electric-500 hover:shadow-lg transition">
                @if($brand->logo)
                    <img loading="lazy" src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" class="w-full h-full object-contain filter grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 transition duration-300">
                @else
                    <span class="text-xs font-bold text-slate-400 group-hover:text-electric-600">{{ $brand->name }}</span>
                @endif
            </a>
        @endforeach
    </div>
</section>
