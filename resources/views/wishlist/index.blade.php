@extends('account.layout')

@section('title', 'Your Saved Wishlist — Soket Plus')

@section('account_content')
<div class="space-y-6">
    <div>
        <nav class="flex text-xs text-slate-500 items-center gap-2 mb-2">
            <a href="{{ route('home') }}" class="hover:text-electric-600">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-bold text-slate-800">Saved Wishlist</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Saved Electrical Supplies</h1>
    </div>

    @if($wishlists->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 space-y-4 max-w-md mx-auto">
            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                <i data-lucide="heart" class="w-8 h-8"></i>
            </div>
            <h3 class="text-base font-bold text-slate-800">No items in your wishlist yet</h3>
            <p class="text-xs text-slate-500">Tap the heart icon on any product to save it here for future project specifications.</p>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-electric-600 text-white text-xs font-bold hover:bg-electric-700 transition">
                <span>Browse Products</span>
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($wishlists as $item)
                @if($item->product)
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-xs flex flex-col sm:flex-row gap-6 items-start sm:items-center">
                        <!-- Image -->
                        <div class="w-24 h-24 flex-shrink-0 bg-slate-50 border border-slate-100 rounded-xl p-2 flex items-center justify-center">
                            <img loading="lazy" src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : asset('images/products/switch.svg') }}" 
                                alt="{{ $item->product->name }}" 
                                class="max-w-full max-h-full object-contain mix-blend-multiply"
                            >
                        </div>
                        
                        <!-- Details -->
                        <div class="flex-1 min-w-0 space-y-2">
                            <div class="flex flex-wrap gap-2 items-center">
                                @if($item->product->brand)
                                    <span class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">{{ $item->product->brand->name }}</span>
                                    <span class="text-slate-300">•</span>
                                @endif
                                <span class="text-[10px] font-semibold text-slate-400">SKU: {{ $item->product->sku }}</span>
                            </div>
                            
                            <h3 class="text-base sm:text-lg font-black text-slate-900 leading-tight line-clamp-2">
                                <a href="{{ route('shop.show', $item->product->slug) }}" class="hover:text-electric-600 transition">{{ $item->product->name }}</a>
                            </h3>

                            <div class="flex flex-wrap items-center gap-4 pt-1">
                                <div class="text-lg font-black text-electric-600">
                                    ৳{{ number_format($item->product->price, 2) }}
                                </div>
                                
                                @if($item->added_price && $item->product->price < $item->added_price)
                                    <div class="px-2 py-1 bg-rose-50 border border-rose-200 rounded-md text-rose-600 text-[10px] font-bold flex items-center gap-1">
                                        <i data-lucide="trending-down" class="w-3 h-3"></i>
                                        Price Dropped (was ৳{{ number_format($item->added_price, 2) }})
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="w-full sm:w-auto flex sm:flex-col items-center sm:items-end justify-between gap-3 border-t sm:border-t-0 border-slate-100 pt-4 sm:pt-0">
                            <!-- Stock Status -->
                            @if($item->product->is_in_stock)
                                <div class="text-xs font-bold text-emerald-600 flex items-center gap-1.5 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-100">
                                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                                    In Stock
                                </div>
                            @else
                                <div class="text-xs font-bold text-rose-500 flex items-center gap-1.5 bg-rose-50 px-3 py-1.5 rounded-full border border-rose-100">
                                    <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                                    Out of Stock
                                </div>
                            @endif

                            <div class="flex items-center gap-2">
                                <!-- Remove -->
                                <form action="{{ route('wishlist.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="wishlist_id" value="{{ $item->id }}">
                                    <button type="submit" class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition" title="Remove from wishlist">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>

                                <!-- Move to Cart -->
                                <form action="{{ route('wishlist.move') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="wishlist_id" value="{{ $item->id }}">
                                    <button 
                                        type="submit" 
                                        @if(!$item->product->is_in_stock) disabled @endif
                                        class="px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $item->product->is_in_stock ? 'bg-electric-600 hover:bg-electric-700 text-white shadow-md shadow-electric-600/20' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}"
                                    >
                                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                        <span>Move to Basket</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="pt-4">
            {{ $wishlists->links() }}
        </div>
    @endif

</div>
@endsection
