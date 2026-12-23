@props(['product'])

<div class="group relative bg-white border border-slate-200 hover:border-electric-500 rounded-2xl p-4 transition-all duration-300 hover:shadow-[0_10px_40px_-15px_rgba(37,99,235,0.15)] flex flex-col justify-between overflow-hidden">
    
    <!-- Discount Badge -->
    @if($product->discount_percentage > 0)
        <div class="absolute top-4 left-4 z-10 px-2.5 py-1 rounded-lg text-[10px] font-black bg-flare-500 text-white shadow-sm flex items-center gap-1">
            <i data-lucide="tag" class="w-3 h-3"></i>
            -{{ $product->discount_percentage }}%
        </div>
    @endif

    <!-- Product Image Preview with Hover Actions -->
    <div class="relative block aspect-square w-full bg-slate-50 rounded-xl mb-4 overflow-hidden group/img flex items-center justify-center">
        <a href="{{ route('shop.show', $product->slug) }}" class="block w-full h-full p-4">
            <img loading="lazy" src="{{ $product->primaryImage ? asset($product->primaryImage->image_path) : asset('images/products/switch.svg') }}" 
                alt="{{ $product->name }}" 
                class="w-full h-full object-contain mix-blend-multiply transition-transform duration-500 group-hover/img:scale-110"
            >
        </a>

        <!-- Hover Quick Actions Array -->
        <div class="absolute right-3 top-3 flex flex-col gap-2 translate-x-12 opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300 z-10">
            <!-- Quick View -->
            <button 
                type="button" 
                @click.prevent="$store.quickView.openQuickView({{ $product->id }})"
                class="w-8 h-8 rounded-full bg-white text-slate-600 hover:text-white hover:bg-electric-600 shadow-md flex items-center justify-center transition-colors cursor-pointer group/btn"
                title="Quick View"
            >
                <i data-lucide="eye" class="w-4 h-4 group-hover/btn:scale-110 transition-transform"></i>
            </button>
            
            <!-- Compare -->
            <button 
                type="button" 
                @click.prevent="Alpine.store('compare').add({{ $product->id }})"
                class="w-8 h-8 rounded-full bg-white text-slate-600 hover:text-white hover:bg-electric-600 shadow-md flex items-center justify-center transition-colors cursor-pointer group/btn"
                title="Compare"
            >
                <i data-lucide="arrow-left-right" class="w-4 h-4 group-hover/btn:scale-110 transition-transform"></i>
            </button>

            <!-- Wishlist (Hover Action) -->
            <button 
                type="button" 
                @click.prevent="Alpine.store('wishlist').toggle({{ $product->id }})"
                class="w-8 h-8 rounded-full bg-white text-slate-600 hover:text-white hover:bg-rose-500 shadow-md flex items-center justify-center transition-colors cursor-pointer group/btn"
                title="Add to Wishlist"
            >
                <i data-lucide="heart" class="w-4 h-4 group-hover/btn:scale-110 transition-transform"></i>
            </button>
        </div>
    </div>

    <!-- Product Details Content -->
    <div class="flex flex-col flex-grow">
        
        <!-- Brand -->
        <div class="text-[10px] font-black tracking-widest text-slate-400 uppercase mb-1.5">
            {{ $product->brand ? $product->brand->name : 'SoketPlus' }}
        </div>

        <!-- Product Name -->
        <h3 class="text-sm font-bold text-slate-900 leading-tight hover:text-electric-600 line-clamp-2 transition mb-2">
            <a href="{{ route('shop.show', $product->slug) }}">
                {{ $product->name }}
            </a>
        </h3>

        <!-- Star Ratings -->
        <div class="flex items-center gap-1 mb-3">
            <div class="flex items-center text-amber-400 text-xs">
                @for($i = 0; $i < 5; $i++)
                    <i data-lucide="star" class="w-3.5 h-3.5 fill-current text-amber-400"></i>
                @endfor
            </div>
        </div>
        
        <!-- Spacer to push price to bottom -->
        <div class="flex-grow"></div>

        <!-- Pricing -->
        <div class="flex items-end gap-2 mb-4 pt-3 border-t border-slate-100">
            <span class="text-lg font-black text-slate-900 tracking-tight">
                ৳{{ number_format($product->price, 2) }}
            </span>
            @if($product->compare_at_price && $product->compare_at_price > $product->price)
                <span class="text-xs font-medium text-slate-400 line-through mb-0.5">
                    ৳{{ number_format($product->compare_at_price, 2) }}
                </span>
            @endif
        </div>

        <!-- Action Grid (Add to Cart + Wishlist/Secondary Action) -->
        <div class="grid grid-cols-4 gap-2 mt-auto">
            <button 
                type="button" 
                @click="Alpine.store('cart').add({{ $product->id }}, 1)"
                class="col-span-3 w-full py-2.5 bg-slate-900 hover:bg-electric-600 text-white rounded-xl font-bold text-xs transition-colors flex items-center justify-center gap-2 shadow-sm group/cart"
            >
                <i data-lucide="shopping-bag" class="w-4 h-4 group-hover/cart:animate-bounce"></i>
                <span>Add to Cart</span>
            </button>

            <!-- Permanent Wishlist Action on Card Bottom -->
            <button 
                type="button" 
                @click.prevent="Alpine.store('wishlist').toggle({{ $product->id }})"
                class="col-span-1 flex items-center justify-center p-2 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-500 border border-transparent transition-colors group/wish"
                title="Add to Wishlist"
            >
                <i data-lucide="heart" class="w-5 h-5 group-hover/wish:fill-rose-100"></i>
            </button>
        </div>
    </div>
</div>
