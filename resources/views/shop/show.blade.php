@extends('layouts.app')

@section('title', ($product->meta_title ?: $product->name) . ' — Soket Plus Official Factory Store')
@section('meta_description', $product->meta_description ?: Str::limit(strip_tags($product->short_description ?: $product->description), 160))
@if($product->meta_keywords)
@section('meta_keywords', $product->meta_keywords)
@endif
@section('og_type', 'product')
@section('og_image', $product->primaryImage ? asset($product->primaryImage->image_path) : asset('images/logo.png'))

@section('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org/",
  "@type": "Product",
  "name": "{{ addslashes($product->name) }}",
  "image": [
    "{{ $product->primaryImage ? asset($product->primaryImage->image_path) : asset('images/products/switch.svg') }}"
  ],
  "description": "{{ addslashes(Str::limit(strip_tags($product->short_description ?: $product->description), 250)) }}",
  "sku": "{{ $product->sku }}",
  "mpn": "{{ $product->model_number ?: $product->sku }}",
  @if($product->barcode)
  "gtin": "{{ $product->barcode }}",
  @endif
  "brand": {
    "@type": "Brand",
    "name": "{{ $product->brand ? $product->brand->name : 'Soket Plus' }}"
  },
  @if($product->manufacturer)
  "manufacturer": {
    "@type": "Organization",
    "name": "{{ $product->manufacturer }}"
  },
  @endif
  @if($product->country_of_origin)
  "countryOfOrigin": {
    "@type": "Country",
    "name": "{{ $product->country_of_origin }}"
  },
  @endif
  "offers": {
    "@type": "Offer",
    "url": "{{ route('shop.show', $product->slug) }}",
    "priceCurrency": "BDT",
    "price": "{{ $product->price }}",
    "priceValidUntil": "{{ now()->addYear()->format('Y-m-d') }}",
    "itemCondition": "https://schema.org/NewCondition",
    "availability": "{{ $product->stock_quantity > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}",
    "seller": {
      "@type": "Organization",
      "name": "Soket Plus",
      "url": "https://soketplus.com"
    }
  }
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "{{ route('home') }}"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Shop",
      "item": "{{ route('shop.index') }}"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "{{ addslashes($product->category->name) }}",
      "item": "{{ route('shop.category', $product->category->slug) }}"
    },
    @if($product->subcategory)
    {
      "@type": "ListItem",
      "position": 4,
      "name": "{{ addslashes($product->subcategory->name) }}",
      "item": "{{ route('shop.category', $product->subcategory->slug) }}"
    },
    {
      "@type": "ListItem",
      "position": 5,
      "name": "{{ addslashes($product->name) }}"
    }
    @else
    {
      "@type": "ListItem",
      "position": 4,
      "name": "{{ addslashes($product->name) }}"
    }
    @endif
  ]
}
</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12" x-data="{
    selectedVariantId: {{ $product->variants->first()?->id ?? 'null' }},
    currentPrice: {{ $product->variants->first()?->price ?? $product->price }},
    currentSku: '{{ $product->variants->first()?->sku ?? $product->sku }}',
    quantity: 1,
    activeTab: 'specs',
    activeImage: '{{ $product->primaryImage ? asset($product->primaryImage->image_path) : asset('images/products/switch.svg') }}',
    updateVariant(variant) {
        this.selectedVariantId = variant.id;
        this.currentPrice = variant.price;
        this.currentSku = variant.sku || '{{ $product->sku }}';
    },
    async buyNow() {
        await Alpine.store('cart').add({{ $product->id }}, this.quantity, this.selectedVariantId);
        window.location.href = '{{ route('checkout.index') }}';
    }
}">

    <!-- 1. Breadcrumbs -->
    <nav class="flex text-xs text-slate-500 items-center gap-2 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-electric-600">Home</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
        <a href="{{ route('shop.index') }}" class="hover:text-electric-600">Shop</a>
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
        <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-electric-600">{{ $product->category->name }}</a>
        @if($product->subcategory)
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('shop.category', $product->subcategory->slug) }}" class="hover:text-electric-600">{{ $product->subcategory->name }}</a>
        @endif
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
        <span class="font-bold text-slate-800 truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <!-- 2. Product Overview Grid (Gallery + Details) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs">
        
        <!-- Left: Image Gallery -->
        <div class="lg:col-span-6 space-y-4">
            <!-- Main Preview Container -->
            <div class="aspect-square w-full bg-slate-50 rounded-3xl p-8 border border-slate-100 flex items-center justify-center relative overflow-hidden group">
                <img 
                    :src="activeImage" 
                    alt="{{ $product->name }}" 
                    class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105"
                >

                <!-- Status & Merchandising Badges -->
                <div class="absolute top-4 left-4 flex flex-col gap-1.5 z-10">
                    @if($product->is_deal)
                        <div class="px-3 py-1 rounded-full bg-flare-600 text-white text-[10px] font-black tracking-wider uppercase flex items-center gap-1 shadow-md">
                            <i data-lucide="zap" class="w-3.5 h-3.5 fill-current"></i>
                            <span>LIMITED DEAL</span>
                        </div>
                    @endif
                    @if($product->is_best_seller)
                        <div class="px-3 py-1 rounded-full bg-amber-500 text-white text-[10px] font-black tracking-wider uppercase flex items-center gap-1 shadow-md">
                            <i data-lucide="award" class="w-3.5 h-3.5 fill-current"></i>
                            <span>BEST SELLER</span>
                        </div>
                    @endif
                    @if($product->is_new_arrival)
                        <div class="px-3 py-1 rounded-full bg-electric-600 text-white text-[10px] font-black tracking-wider uppercase flex items-center gap-1 shadow-md">
                            <i data-lucide="sparkles" class="w-3.5 h-3.5 fill-current"></i>
                            <span>NEW ARRIVAL</span>
                        </div>
                    @endif
                    @if($product->is_featured)
                        <div class="px-3 py-1 rounded-full bg-emerald-600 text-white text-[10px] font-black tracking-wider uppercase flex items-center gap-1 shadow-md">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5 fill-current"></i>
                            <span>FEATURED</span>
                        </div>
                    @endif
                </div>

                <!-- Floating Action Buttons -->
                <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                    <button 
                        type="button" 
                        @click.prevent="Alpine.store('wishlist').toggle({{ $product->id }})"
                        class="w-10 h-10 rounded-full bg-white text-slate-400 hover:text-rose-600 shadow-md flex items-center justify-center transition border border-slate-200"
                        title="Add to Wishlist"
                    >
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </button>
                    <button 
                        type="button" 
                        @click.prevent="Alpine.store('compare').add({{ $product->id }})"
                        class="w-10 h-10 rounded-full bg-white text-slate-400 hover:text-indigo-600 shadow-md flex items-center justify-center transition border border-slate-200"
                        title="Compare Product"
                    >
                        <i data-lucide="arrow-left-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Thumbnail Selector -->
            @if($product->images->isNotEmpty())
                <div class="flex items-center gap-3 overflow-x-auto pb-2">
                    @foreach($product->images as $img)
                        <button 
                            type="button" 
                            @click="activeImage = '{{ asset($img->image_path) }}'"
                            class="w-20 h-20 rounded-2xl bg-slate-50 p-2 border-2 transition overflow-hidden flex-shrink-0"
                            :class="activeImage === '{{ asset($img->image_path) }}' ? 'border-electric-600 ring-2 ring-electric-100' : 'border-slate-200 hover:border-slate-300'"
                        >
                            <img loading="lazy" src="{{ asset($img->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Purchasing Details -->
        <div class="lg:col-span-6 flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                
                <!-- Brand, Subcategory & Category Meta -->
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="flex items-center gap-2 flex-wrap">
                        @if($product->brand)
                            <a href="{{ route('shop.brand', $product->brand->slug) }}" class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-slate-900 text-white hover:bg-electric-600 transition">
                                {{ $product->brand->name }}
                            </a>
                        @endif
                        <span class="text-xs text-slate-400">•</span>
                        <a href="{{ route('shop.category', $product->category->slug) }}" class="text-xs text-slate-600 font-semibold hover:text-electric-600">
                            {{ $product->category->name }}
                        </a>
                        @if($product->subcategory)
                            <span class="text-xs text-slate-400">/</span>
                            <a href="{{ route('shop.category', $product->subcategory->slug) }}" class="text-xs text-slate-500 font-medium hover:text-electric-600">
                                {{ $product->subcategory->name }}
                            </a>
                        @endif
                        @if($product->product_type)
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 uppercase">
                                {{ $product->product_type }}
                            </span>
                        @endif
                    </div>

                    <!-- SKU, Barcode & Model Number Tags -->
                    <div class="flex items-center gap-2 flex-wrap">
                        @if($product->model_number)
                            <span class="text-xs font-mono text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                                Model: <span class="font-bold text-slate-800">{{ $product->model_number }}</span>
                            </span>
                        @endif
                        <span class="text-xs font-mono text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                            SKU: <span x-text="currentSku"></span>
                        </span>
                        @if($product->barcode)
                            <span class="text-xs font-mono text-slate-400 bg-slate-50 px-2 py-1 rounded-lg border border-slate-100 hidden sm:inline-block" title="Barcode">
                                ║▌ {{ $product->barcode }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Product Name -->
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 tracking-tight leading-snug">
                    {{ $product->name }}
                </h1>

                <!-- Reviews & Verified Badge -->
                <div class="flex items-center gap-3 text-xs flex-wrap">
                    <div class="flex items-center text-amber-400">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star" class="w-4 h-4 {{ $i <= $product->average_rating ? 'fill-current' : 'text-slate-200' }}"></i>
                        @endfor
                    </div>
                    <span class="font-bold text-slate-700">{{ $product->average_rating }}</span>
                    <span class="text-slate-400">({{ $product->reviews_count }} verified reviews)</span>
                    <span class="text-slate-300">|</span>
                    <span class="text-emerald-600 font-bold flex items-center gap-1">
                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Authentic Factory Direct
                    </span>
                    @if($product->country_of_origin)
                        <span class="text-slate-300">|</span>
                        <span class="text-slate-500 font-medium flex items-center gap-1">
                            <i data-lucide="globe" class="w-3.5 h-3.5 text-slate-400"></i> Origin: {{ $product->country_of_origin }}
                        </span>
                    @endif
                </div>

                <!-- Price Block -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-baseline justify-between flex-wrap gap-3">
                    <div class="space-y-1">
                        <div class="flex items-baseline gap-3">
                            <div class="text-2xl sm:text-3xl font-black text-slate-900">
                                ৳<span x-text="Number(currentPrice).toLocaleString('en-US', { minimumFractionDigits: 2 })"></span>
                            </div>
                            @if($product->compare_at_price && $product->compare_at_price > $product->price)
                                <div class="text-sm text-slate-400 line-through">
                                    ৳{{ number_format($product->compare_at_price, 2) }}
                                </div>
                                <span class="px-2 py-0.5 rounded-md text-xs font-black bg-flare-100 text-flare-700">
                                    Save ৳{{ number_format($product->compare_at_price - $product->price, 2) }}
                                </span>
                            @elseif($product->sale_price && $product->sale_price < $product->price)
                                <div class="text-sm text-slate-400 line-through">
                                    ৳{{ number_format($product->price, 2) }}
                                </div>
                            @endif
                        </div>
                        <div class="text-[11px] text-slate-500 flex items-center gap-2">
                            <span>Inclusive of {{ $product->tax_rate > 0 ? $product->tax_rate . '% VAT' : 'Standard Taxes' }}</span>
                            @if($product->wholesale_price)
                                <span class="text-slate-300">•</span>
                                <span class="text-electric-700 font-semibold">Contractor Wholesale Eligible</span>
                            @endif
                        </div>
                    </div>

                    <!-- Stock Status -->
                    <div>
                        @if($product->stock_quantity > 0)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                In Stock ({{ $product->stock_quantity }} Available)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                Out of Stock
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Quick Technical Specs Highlights Bar -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 py-3 px-4 bg-slate-50/70 rounded-2xl border border-slate-100 text-[11px]">
                    @if($product->voltage)
                        <div class="space-y-0.5">
                            <span class="text-slate-400 uppercase font-semibold text-[10px] block">Voltage</span>
                            <span class="font-bold text-slate-800 flex items-center gap-1">
                                <i data-lucide="zap" class="w-3.5 h-3.5 text-amber-500"></i>
                                {{ $product->voltage }}
                            </span>
                        </div>
                    @endif
                    @if($product->current)
                        <div class="space-y-0.5">
                            <span class="text-slate-400 uppercase font-semibold text-[10px] block">Rated Current</span>
                            <span class="font-bold text-slate-800 flex items-center gap-1">
                                <i data-lucide="activity" class="w-3.5 h-3.5 text-blue-500"></i>
                                {{ $product->current }}
                            </span>
                        </div>
                    @endif
                    @if($product->material)
                        <div class="space-y-0.5">
                            <span class="text-slate-400 uppercase font-semibold text-[10px] block">Material</span>
                            <span class="font-bold text-slate-800 flex items-center gap-1 truncate" title="{{ $product->material }}">
                                <i data-lucide="shield" class="w-3.5 h-3.5 text-emerald-500"></i>
                                {{ $product->material }}
                            </span>
                        </div>
                    @endif
                    @if($product->warranty_period)
                        <div class="space-y-0.5">
                            <span class="text-slate-400 uppercase font-semibold text-[10px] block">Warranty</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <i data-lucide="award" class="w-3.5 h-3.5 text-emerald-500"></i>
                                {{ $product->warranty_period }}
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Short Overview -->
                @if($product->short_description)
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ $product->short_description }}
                    </p>
                @endif

                <!-- Key Engineering Features & Applications -->
                @if(!empty($product->features) && count($product->features) > 0)
                    <div class="space-y-2 pt-2 border-t border-slate-100">
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-electric-600"></i>
                            Key Features & Highlights
                        </label>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs text-slate-600">
                            @foreach($product->features as $feature)
                                <li class="flex items-start gap-2">
                                    <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600 mt-0.5 shrink-0"></i>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(!empty($product->applications) && count($product->applications) > 0)
                    <div class="space-y-2 pt-2 border-t border-slate-100">
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                            <i data-lucide="layers" class="w-3.5 h-3.5 text-electric-600"></i>
                            Recommended Applications
                        </label>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($product->applications as $app)
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200/60">
                                    {{ $app }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Product Variants (Ratings, Gangs, Amperage, Colors) -->
                @if($product->variants->isNotEmpty())
                    <div class="space-y-2 pt-2 border-t border-slate-100">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
                            Select Specification / Rating:
                        </label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->variants as $variant)
                                <button 
                                    type="button" 
                                    @click="updateVariant({{ $variant->toJson() }})"
                                    class="px-4 py-2 text-xs font-bold rounded-xl border-2 transition text-left"
                                    :class="selectedVariantId === {{ $variant->id }} ? 'border-electric-600 bg-electric-50 text-electric-900 shadow-xs' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'"
                                >
                                    <div>{{ $variant->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-normal">৳{{ number_format($variant->price, 2) }}</div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quantity Selection & Primary Action Buttons -->
                <div class="pt-4 border-t border-slate-100 space-y-3">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center border border-slate-300 rounded-2xl bg-slate-50 overflow-hidden">
                            <button 
                                type="button" 
                                @click="if(quantity > 1) quantity--" 
                                class="px-3.5 py-3 text-sm text-slate-700 hover:bg-slate-200 font-bold"
                            >-</button>
                            <input 
                                type="number" 
                                x-model="quantity" 
                                min="1" 
                                max="{{ $product->stock_quantity }}" 
                                class="w-14 text-center text-sm font-bold bg-transparent border-0 focus:ring-0"
                            >
                            <button 
                                type="button" 
                                @click="if(quantity < {{ $product->stock_quantity }}) quantity++" 
                                class="px-3.5 py-3 text-sm text-slate-700 hover:bg-slate-200 font-bold"
                            >+</button>
                        </div>

                        <!-- Add to Basket AJAX Button -->
                        <button 
                            type="button" 
                            @click="Alpine.store('cart').add({{ $product->id }}, quantity, selectedVariantId)"
                            class="flex-1 py-3.5 px-6 bg-electric-600 hover:bg-electric-700 text-white rounded-2xl font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2 shadow-lg shadow-electric-600/20"
                        >
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            <span>Add to Basket</span>
                        </button>

                        <!-- Direct Buy Now Button -->
                        <button 
                            type="button" 
                            @click="buyNow()"
                            class="py-3.5 px-6 bg-flare-600 hover:bg-flare-700 text-white rounded-2xl font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-flare-600/20"
                        >
                            <span>Buy Now</span>
                        </button>
                    </div>

                    <!-- Contractor Wholesale Bulk Inquiry -->
                    <div class="pt-2">
                        <button 
                            type="button" 
                            @click="$dispatch('open-quote-modal', { productId: {{ $product->id }}, productName: '{{ addslashes($product->name) }}' })"
                            class="w-full py-2.5 px-4 rounded-2xl border border-dashed border-slate-300 hover:border-flare-500 hover:bg-flare-50/50 text-slate-700 hover:text-flare-700 text-xs font-bold transition flex items-center justify-center gap-2"
                        >
                            <i data-lucide="briefcase" class="w-4 h-4 text-flare-600"></i>
                            <span>Ordering for a Building Project? Request Contractor Wholesale Quote</span>
                        </button>
                    </div>

                    <!-- Ask on WhatsApp -->
                    @php
                        $waNum = \App\Models\Setting::get('whatsapp_number', env('WHATSAPP_NUMBER'));
                        if ($waNum) {
                            $waNum = preg_replace('/[^0-9]/', '', $waNum);
                            $waMsg = urlencode("Hi Soket Plus,\nI'm interested in:\nProduct: {$product->name}\nSKU: {$product->sku}\nPrice: ৳{$product->price}\nURL: " . route('shop.show', $product->slug));
                        }
                    @endphp
                    @if($waNum)
                    <div class="pt-2">
                        <a 
                            href="https://wa.me/{{ $waNum }}?text={{ $waMsg }}" 
                            target="_blank" 
                            rel="noopener noreferrer"
                            class="w-full py-2.5 px-4 rounded-2xl bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white border border-[#25D366]/20 text-xs font-bold transition flex items-center justify-center gap-2"
                        >
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <span>Ask on WhatsApp</span>
                        </a>
                    </div>
                    @endif
                </div>

            </div>

            <!-- Quick Trust Guarantee -->
            <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-100 text-[11px] text-slate-500">
                <div class="flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-500"></i>
                    <span>{{ $product->warranty_period }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <i data-lucide="refresh-cw" class="w-4 h-4 text-electric-500"></i>
                    <span>7 Days Replacement Policy</span>
                </div>
            </div>
        </div>

    </div>

    <!-- 3. Tabbed Information Matrix (Specs, Description, Media & Docs, Reviews, Delivery) -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        
        <!-- Tab Headers -->
        <div class="flex border-b border-slate-200 bg-slate-50 overflow-x-auto text-xs font-bold">
            <button 
                type="button" 
                @click="activeTab = 'specs'"
                class="px-6 py-4 border-b-2 transition flex items-center gap-2 whitespace-nowrap"
                :class="activeTab === 'specs' ? 'border-electric-600 text-electric-600 bg-white' : 'border-transparent text-slate-600 hover:text-slate-900'"
            >
                <i data-lucide="cpu" class="w-4 h-4"></i>
                <span>Technical Specifications</span>
            </button>

            <button 
                type="button" 
                @click="activeTab = 'description'"
                class="px-6 py-4 border-b-2 transition flex items-center gap-2 whitespace-nowrap"
                :class="activeTab === 'description' ? 'border-electric-600 text-electric-600 bg-white' : 'border-transparent text-slate-600 hover:text-slate-900'"
            >
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Overview & Description</span>
            </button>

            @if($product->video_url || $product->datasheet_path || !empty($product->documents))
                <button 
                    type="button" 
                    @click="activeTab = 'media_docs'"
                    class="px-6 py-4 border-b-2 transition flex items-center gap-2 whitespace-nowrap"
                    :class="activeTab === 'media_docs' ? 'border-electric-600 text-electric-600 bg-white' : 'border-transparent text-slate-600 hover:text-slate-900'"
                >
                    <i data-lucide="file-check" class="w-4 h-4"></i>
                    <span>Video & Documents</span>
                </button>
            @endif

            <button 
                type="button" 
                @click="activeTab = 'reviews'"
                class="px-6 py-4 border-b-2 transition flex items-center gap-2 whitespace-nowrap"
                :class="activeTab === 'reviews' ? 'border-electric-600 text-electric-600 bg-white' : 'border-transparent text-slate-600 hover:text-slate-900'"
            >
                <i data-lucide="message-square" class="w-4 h-4"></i>
                <span>Customer Reviews ({{ $product->reviews_count }})</span>
            </button>

            <button 
                type="button" 
                @click="activeTab = 'shipping'"
                class="px-6 py-4 border-b-2 transition flex items-center gap-2 whitespace-nowrap"
                :class="activeTab === 'shipping' ? 'border-electric-600 text-electric-600 bg-white' : 'border-transparent text-slate-600 hover:text-slate-900'"
            >
                <i data-lucide="truck" class="w-4 h-4"></i>
                <span>Delivery & Warranty</span>
            </button>

            <button 
                type="button" 
                @click="activeTab = 'qa'"
                class="px-6 py-4 border-b-2 transition flex items-center gap-2 whitespace-nowrap"
                :class="activeTab === 'qa' ? 'border-electric-600 text-electric-600 bg-white' : 'border-transparent text-slate-600 hover:text-slate-900'"
            >
                <i data-lucide="help-circle" class="w-4 h-4"></i>
                <span>Questions & Answers ({{ $product->questions->count() }})</span>
            </button>
        </div>

        <!-- Tab 1: Technical Specifications Table (All 52 Attributes Supported) -->
        <div x-show="activeTab === 'specs'" class="p-6 sm:p-8 space-y-8">
            <div>
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-900 flex items-center gap-2">
                    <i data-lucide="layers" class="w-4 h-4 text-electric-600"></i>
                    Comprehensive Engineering Parameter Matrix
                </h3>
                <p class="text-xs text-slate-500 mt-1">Full specification sheet verified under national electrical testing standards.</p>
            </div>

            <!-- Group 1: Identity & Classification -->
            <div class="space-y-3">
                <h4 class="text-xs font-black uppercase tracking-wider text-slate-700 bg-slate-100 px-3.5 py-1.5 rounded-lg inline-block">
                    1. Product Identification & Origin
                </h4>
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-xs text-left border-collapse">
                        <tbody>
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70 w-1/3">Product ID</th>
                                <td class="py-2.5 px-4 font-mono font-semibold text-slate-800">#{{ $product->id }}</td>
                            </tr>
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Model Number</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->model_number ?: 'N/A' }}</td>
                            </tr>
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">SKU (Stock Keeping Unit)</th>
                                <td class="py-2.5 px-4 font-mono font-semibold text-slate-800">{{ $product->sku }}</td>
                            </tr>
                            @if($product->barcode)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Barcode (EAN/UPC)</th>
                                <td class="py-2.5 px-4 font-mono font-semibold text-slate-800">{{ $product->barcode }}</td>
                            </tr>
                            @endif
                            @if($product->product_type)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Product Classification Type</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->product_type }}</td>
                            </tr>
                            @endif
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Brand</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->brand ? $product->brand->name : 'Soket Plus' }}</td>
                            </tr>
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Manufacturer</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->manufacturer ?: 'Soket Plus Industries' }}</td>
                            </tr>
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Country of Origin</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->country_of_origin ?: 'Bangladesh' }}</td>
                            </tr>
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Primary Category</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->category->name }}</td>
                            </tr>
                            @if($product->subcategory)
                            <tr class="hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Subcategory</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->subcategory->name }}</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Group 2: Electrical & Power Parameters -->
            <div class="space-y-3">
                <h4 class="text-xs font-black uppercase tracking-wider text-slate-700 bg-slate-100 px-3.5 py-1.5 rounded-lg inline-block">
                    2. Electrical & Power Parameters
                </h4>
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-xs text-left border-collapse">
                        <tbody>
                            @if($product->voltage)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70 w-1/3">Rated Operating Voltage</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->voltage }}</td>
                            </tr>
                            @endif
                            @if($product->current)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Rated Current / Amperage</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->current }}</td>
                            </tr>
                            @endif
                            @if($product->frequency)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Operating Frequency</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->frequency }}</td>
                            </tr>
                            @endif
                            @if($product->power)
                            <tr class="hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Rated Power / Wattage</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->power }}</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Group 3: Physical & Mechanical Properties -->
            <div class="space-y-3">
                <h4 class="text-xs font-black uppercase tracking-wider text-slate-700 bg-slate-100 px-3.5 py-1.5 rounded-lg inline-block">
                    3. Physical & Mechanical Properties
                </h4>
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-xs text-left border-collapse">
                        <tbody>
                            @if($product->formatted_dimensions)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70 w-1/3">Dimensions (L × W × H)</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->formatted_dimensions }}</td>
                            </tr>
                            @endif
                            @if($product->weight)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Unit Net Weight</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->weight }} kg ({{ $product->weight * 1000 }} g)</td>
                            </tr>
                            @endif
                            @if($product->material)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Enclosure Material</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->material }}</td>
                            </tr>
                            @endif
                            @if($product->color)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Surface Finish & Color</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->color }}</td>
                            </tr>
                            @endif
                            @if($product->size)
                            <tr class="hover:bg-slate-50">
                                <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70">Frame Size / Gang</th>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $product->size }}</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Group 4: Additional Dynamic Specifications -->
            @if(!empty($product->specifications))
            <div class="space-y-3">
                <h4 class="text-xs font-black uppercase tracking-wider text-slate-700 bg-slate-100 px-3.5 py-1.5 rounded-lg inline-block">
                    4. Specialised Ratings & Features
                </h4>
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-xs text-left border-collapse">
                        <tbody>
                            @foreach($product->specifications as $key => $val)
                                <tr class="border-b border-slate-100 hover:bg-slate-50 last:border-0">
                                    <th class="py-2.5 px-4 font-bold text-slate-600 bg-slate-50/70 w-1/3">{{ $key }}</th>
                                    <td class="py-2.5 px-4 font-semibold text-slate-800">{{ is_array($val) ? implode(', ', $val) : $val }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>

        <!-- Tab 2: Detailed Overview -->
        <div x-show="activeTab === 'description'" class="p-6 sm:p-8 prose prose-slate max-w-none text-xs sm:text-sm leading-relaxed text-slate-700">
            {!! $product->description ?: '<p>' . e($product->short_description) . '</p>' !!}
        </div>

        <!-- Tab 3: Video & Technical Documents -->
        @if($product->video_url || $product->datasheet_path || !empty($product->documents))
        <div x-show="activeTab === 'media_docs'" class="p-6 sm:p-8 space-y-8">
            @if($product->video_url)
                @php
                    $embedUrl = null;
                    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $product->video_url, $matches)) {
                        $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                    }
                @endphp
                <div class="space-y-3">
                    <h4 class="text-sm font-black text-slate-900 flex items-center gap-2">
                        <i data-lucide="video" class="w-4 h-4 text-electric-600"></i>
                        Product Demonstration Video
                    </h4>
                    @if($embedUrl)
                        <div class="aspect-video w-full max-w-3xl rounded-2xl overflow-hidden border border-slate-200 shadow-xs bg-slate-900">
                            <iframe 
                                src="{{ $embedUrl }}" 
                                title="{{ $product->name }} Video" 
                                class="w-full h-full border-0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen
                            ></iframe>
                        </div>
                    @else
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                            <span class="text-xs text-slate-700 font-semibold">Watch product presentation & installation video</span>
                            <a href="{{ $product->video_url }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-electric-600 text-white rounded-xl text-xs font-bold hover:bg-electric-700 transition flex items-center gap-1.5">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                <span>Open Video Link</span>
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            @if($product->datasheet_path || !empty($product->documents))
                <div class="space-y-4">
                    <h4 class="text-sm font-black text-slate-900 flex items-center gap-2">
                        <i data-lucide="file-text" class="w-4 h-4 text-electric-600"></i>
                        Engineering Datasheets & User Manuals
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if($product->datasheet_path)
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-electric-100 text-electric-700 flex items-center justify-center shrink-0">
                                        <i data-lucide="file-code" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">Technical Datasheet (PDF)</div>
                                        <div class="text-[10px] text-slate-500">Official Factory Specifications & Dimensions</div>
                                    </div>
                                </div>
                                <a href="{{ asset($product->datasheet_path) }}" target="_blank" download class="px-3.5 py-2 bg-white hover:bg-electric-50 text-electric-600 border border-electric-200 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                    <span>Download</span>
                                </a>
                            </div>
                        @endif

                        @if(!empty($product->documents))
                            @foreach($product->documents as $doc)
                                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                                            <i data-lucide="file" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-slate-900">{{ basename($doc) }}</div>
                                            <div class="text-[10px] text-slate-500">Document Resource</div>
                                        </div>
                                    </div>
                                    <a href="{{ asset($doc) }}" target="_blank" download class="px-3.5 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                        <span>Download</span>
                                    </a>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endif
        </div>
        @endif

        <!-- Tab 4: Customer Reviews -->
        <div x-show="activeTab === 'reviews'" class="p-6 sm:p-8 space-y-8" x-data="{ showReviewForm: false, rating: 5, hoverRating: 0 }">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-6 pb-6 border-b border-slate-100">
                <div class="flex items-center gap-6 text-center sm:text-left">
                    <div class="text-4xl font-black text-slate-900">{{ $product->average_rating }}</div>
                    <div class="space-y-1">
                        <div class="flex items-center justify-center sm:justify-start text-amber-400">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" class="w-4 h-4 {{ $i <= $product->average_rating ? 'fill-current' : 'text-slate-200' }}"></i>
                            @endfor
                        </div>
                        <div class="text-xs text-slate-400">Based on {{ $product->reviews->count() }} verified customer reviews</div>
                    </div>
                </div>
                
                <button 
                    type="button" 
                    @click="showReviewForm = !showReviewForm" 
                    class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-xs"
                >
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                    <span x-text="showReviewForm ? 'Cancel Review' : 'Write a Review'">Write a Review</span>
                </button>
            </div>

            <!-- Review Submission Form -->
            <div x-show="showReviewForm" x-cloak x-transition class="p-6 bg-slate-50 rounded-3xl border border-slate-200 space-y-4">
                <h4 class="text-sm font-black text-slate-900">Share Your Experience with {{ $product->name }}</h4>
                <form action="{{ route('reviews.store', $product->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <!-- Star Rating Selector -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Overall Rating *</label>
                        <div class="flex items-center gap-1.5">
                            <template x-for="star in [1, 2, 3, 4, 5]">
                                <button 
                                    type="button" 
                                    @click="rating = star" 
                                    @mouseenter="hoverRating = star" 
                                    @mouseleave="hoverRating = 0"
                                    class="p-1 text-slate-200 hover:scale-110 transition-transform"
                                    :class="{ 'text-amber-400': (hoverRating || rating) >= star }"
                                >
                                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                    </svg>
                                </button>
                            </template>
                            <input type="hidden" name="rating" :value="rating">
                            <span class="text-xs font-bold text-slate-500 ml-2" x-text="rating + ' / 5 Stars'"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Your Full Name *</label>
                            <input 
                                type="text" 
                                name="customer_name" 
                                required 
                                value="{{ Auth::check() ? Auth::user()->name : old('customer_name') }}" 
                                placeholder="e.g. Engr. Tanvir Ahmed" 
                                class="w-full text-xs px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                            <input 
                                type="email" 
                                name="customer_email" 
                                required 
                                value="{{ Auth::check() ? Auth::user()->email : old('customer_email') }}" 
                                placeholder="e.g. tanvir@example.com" 
                                class="w-full text-xs px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                            >
                            <p class="text-[10px] text-slate-400 mt-1">If you purchased this item, using your order email unlocks your Verified Buyer badge.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Your Review & Feedback *</label>
                        <textarea 
                            name="comment" 
                            rows="4" 
                            required 
                            placeholder="Describe build quality, switch mechanism, aesthetic finish, or ease of electrical wiring..." 
                            class="w-full text-xs p-3 bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                        >{{ old('comment') }}</textarea>
                    </div>

                    <button 
                        type="submit" 
                        class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-xs"
                    >
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Submit Product Review</span>
                    </button>
                </form>
            </div>

            <!-- Review Items -->
            <div class="space-y-4">
                @forelse($product->reviews as $rev)
                    <div class="p-5 bg-slate-50 rounded-2xl space-y-2 border border-slate-100">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-800">{{ $rev->customer_name }}</span>
                                @if($rev->is_verified_purchase)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 flex items-center gap-1">
                                        <i data-lucide="check" class="w-3 h-3"></i> Verified Buyer
                                    </span>
                                @endif
                            </div>
                            <span class="text-slate-400">{{ $rev->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center text-amber-400">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $rev->rating ? 'fill-current' : 'text-slate-200' }}"></i>
                            @endfor
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $rev->comment }}</p>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-500 space-y-2">
                        <i data-lucide="message-square" class="w-8 h-8 text-slate-300 mx-auto"></i>
                        <p class="text-xs">No reviews submitted yet for this product. Be the first to review!</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Tab 5: Delivery & Warranty -->
        <div x-show="activeTab === 'shipping'" class="p-6 sm:p-8 space-y-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
            <h4 class="font-bold text-slate-800">Dispatch & Logistics</h4>
            <p>Orders confirmed before 2:00 PM are dispatched same-day. We ship across all 64 districts in Bangladesh via insured logistics partners (Steadfast / RedX / SA Paribahan for heavy bulk parcels).</p>
            <h4 class="font-bold text-slate-800 pt-2">Official Factory Warranty Terms</h4>
            <p>This item is protected by the manufacturer's official warranty: <strong>{{ $product->warranty_period }}</strong>. In event of any internal component defect within the coverage window, replacement is facilitated promptly.</p>
            @if($product->warranty)
                <p class="text-xs bg-slate-50 p-3 rounded-xl border border-slate-200">
                    <strong>Warranty Coverage Summary:</strong> {{ $product->warranty }}
                </p>
            @endif
        </div>

        </div>

        <!-- Tab 6: Q&A -->
        <div x-show="activeTab === 'qa'" class="p-6 sm:p-8 space-y-8" x-data="{ showQAForm: false }">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-6 pb-6 border-b border-slate-100">
                <div class="text-sm font-black text-slate-900">
                    Questions & Answers
                    <div class="text-xs text-slate-400 font-normal mt-1">Have a question about this product? Get answers from our experts.</div>
                </div>
                
                <button 
                    type="button" 
                    @click="showQAForm = !showQAForm" 
                    class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-xs"
                >
                    <i data-lucide="help-circle" class="w-4 h-4"></i>
                    <span x-text="showQAForm ? 'Cancel Question' : 'Ask a Question'">Ask a Question</span>
                </button>
            </div>

            <!-- Q&A Submission Form -->
            <div x-show="showQAForm" x-cloak x-transition class="p-6 bg-slate-50 rounded-3xl border border-slate-200 space-y-4">
                <h4 class="text-sm font-black text-slate-900">Ask a Question</h4>
                <form action="{{ route('questions.store', $product->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Your Full Name *</label>
                            <input 
                                type="text" 
                                name="customer_name" 
                                required 
                                value="{{ Auth::check() ? Auth::user()->name : old('customer_name') }}" 
                                placeholder="Your Name" 
                                class="w-full text-xs px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                            <input 
                                type="email" 
                                name="customer_email" 
                                required 
                                value="{{ Auth::check() ? Auth::user()->email : old('customer_email') }}" 
                                placeholder="Your Email (kept private)" 
                                class="w-full text-xs px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Your Question *</label>
                        <textarea 
                            name="question" 
                            rows="4" 
                            required 
                            placeholder="What do you need to know about this product?" 
                            class="w-full text-xs p-3 bg-white border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                        >{{ old('question') }}</textarea>
                    </div>

                    <button 
                        type="submit" 
                        class="px-6 py-2.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-xs"
                    >
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Submit Question</span>
                    </button>
                </form>
            </div>

            <!-- Q&A Items -->
            <div class="space-y-4">
                @forelse($product->questions as $qa)
                    <div class="p-5 bg-slate-50 rounded-2xl space-y-3 border border-slate-100">
                        <!-- Question -->
                        <div class="flex gap-3">
                            <div class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 font-black text-[10px] flex items-center justify-center shrink-0">Q</div>
                            <div>
                                <p class="text-xs font-bold text-slate-800 leading-relaxed">{{ $qa->question }}</p>
                                <div class="text-[10px] text-slate-400 mt-1">Asked by {{ $qa->customer_name ?: 'Anonymous' }} on {{ $qa->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                        <!-- Answer -->
                        @if($qa->answer)
                        <div class="flex gap-3 pl-2 sm:pl-4 mt-2 border-t border-slate-200/50 pt-2">
                            <div class="w-6 h-6 rounded-full bg-electric-100 text-electric-600 font-black text-[10px] flex items-center justify-center shrink-0">A</div>
                            <div>
                                <p class="text-xs text-slate-700 leading-relaxed">{{ $qa->answer }}</p>
                                <div class="text-[10px] text-electric-600 font-bold mt-1">Answered by Soket Plus Support</div>
                            </div>
                        </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-500 space-y-2">
                        <i data-lucide="help-circle" class="w-8 h-8 text-slate-300 mx-auto"></i>
                        <p class="text-xs">No questions have been asked yet. Be the first!</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- 4. Related & Recommended Electrical Supplies -->
    @if($relatedProducts->isNotEmpty())
        <section class="space-y-6 pt-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-black text-slate-900 tracking-tight">Frequently Specified Together</h2>
                <a href="{{ route('shop.category', $product->category->slug) }}" class="text-xs font-bold text-electric-600 hover:text-electric-800">
                    View More in {{ $product->category->name }} &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
