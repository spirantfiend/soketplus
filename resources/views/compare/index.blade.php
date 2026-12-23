@extends('layouts.app')

@section('title', 'Compare Products — Soket Plus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <nav class="flex text-xs text-slate-500 items-center gap-2 mb-2">
                <a href="{{ route('home') }}" class="hover:text-electric-600">Home</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                <span class="font-bold text-slate-800">Compare</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Product Comparison</h1>
        </div>
        
        @if($products->count() > 0)
            <form action="{{ route('compare.clear') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs font-bold text-slate-500 hover:text-rose-600 transition flex items-center gap-1.5 px-3 py-2 rounded-lg hover:bg-rose-50">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Clear All</span>
                </button>
            </form>
        @endif
    </div>

    @if($products->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 space-y-4 max-w-md mx-auto">
            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                <i data-lucide="arrow-left-right" class="w-8 h-8"></i>
            </div>
            <h3 class="text-base font-bold text-slate-800">Your comparison list is empty</h3>
            <p class="text-xs text-slate-500">Add up to 4 items from the shop to compare their specifications side-by-side.</p>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-electric-600 text-white text-xs font-bold hover:bg-electric-700 transition">
                <span>Browse Catalog</span>
            </a>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-x-auto relative">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr>
                        <th class="p-6 bg-slate-50/80 backdrop-blur border-b border-r border-slate-200 w-1/5 sticky left-0 z-20 top-0 text-slate-500 text-xs font-black uppercase tracking-wider">
                            Features & Specs
                        </th>
                        @foreach($products as $product)
                            <th class="p-6 bg-white border-b border-r border-slate-200 w-1/5 align-top relative group">
                                <form action="{{ route('compare.remove') }}" method="POST" class="absolute top-4 right-4 z-10 opacity-0 group-hover:opacity-100 transition">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="bg-white rounded-full p-1.5 shadow-sm border border-slate-200 text-slate-400 hover:text-rose-600 transition" title="Remove">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>

                                <div class="space-y-4">
                                    <div class="w-32 h-32 mx-auto bg-slate-50 rounded-xl p-2 flex items-center justify-center">
                                        <img loading="lazy" src="{{ $product->primaryImage ? asset($product->primaryImage->image_path) : asset('images/products/switch.svg') }}" 
                                            alt="{{ $product->name }}" 
                                            class="max-w-full max-h-full object-contain mix-blend-multiply"
                                        >
                                    </div>
                                    <h3 class="text-sm font-black text-slate-900 leading-tight line-clamp-2 min-h-[2.5rem]">
                                        <a href="{{ route('shop.show', $product->slug) }}" class="hover:text-electric-600 transition">{{ $product->name }}</a>
                                    </h3>
                                    <div class="text-lg font-black text-electric-600">
                                        ৳{{ number_format($product->price, 2) }}
                                    </div>
                                    <div class="pt-2">
                                        <button 
                                            x-data
                                            @click="$store.cart.add({{ $product->id }}, 1)"
                                            class="w-full py-2.5 bg-slate-900 hover:bg-electric-600 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2"
                                        >
                                            <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </th>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++)
                            <th class="p-6 bg-slate-50/50 border-b border-r border-slate-200 w-1/5 align-middle text-center border-dashed">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto text-slate-300 mb-3">
                                    <i data-lucide="plus" class="w-6 h-6"></i>
                                </div>
                                <div class="text-xs font-bold text-slate-400">Empty Slot</div>
                                <a href="{{ route('shop.index') }}" class="text-[10px] text-electric-600 hover:underline font-semibold mt-1 inline-block">Add Product</a>
                            </th>
                        @endfor
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <!-- Brand -->
                    <tr>
                        <td class="p-4 bg-slate-50 border-b border-r border-slate-200 font-bold text-slate-700 sticky left-0 z-10 text-xs">Brand</td>
                        @foreach($products as $product)
                            <td class="p-4 border-b border-r border-slate-100 text-slate-600">{{ $product->brand ? $product->brand->name : '—' }}</td>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++) <td class="p-4 border-b border-r border-slate-100 bg-slate-50/30"></td> @endfor
                    </tr>
                    
                    <!-- Model -->
                    <tr>
                        <td class="p-4 bg-slate-50 border-b border-r border-slate-200 font-bold text-slate-700 sticky left-0 z-10 text-xs">Model</td>
                        @foreach($products as $product)
                            <td class="p-4 border-b border-r border-slate-100 text-slate-600">{{ $product->model_number ?: '—' }}</td>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++) <td class="p-4 border-b border-r border-slate-100 bg-slate-50/30"></td> @endfor
                    </tr>

                    <!-- Rating -->
                    <tr>
                        <td class="p-4 bg-slate-50 border-b border-r border-slate-200 font-bold text-slate-700 sticky left-0 z-10 text-xs">Rating</td>
                        @foreach($products as $product)
                            <td class="p-4 border-b border-r border-slate-100 text-slate-600">
                                @if($product->reviews && $product->reviews->count() > 0)
                                    <div class="flex items-center gap-1.5">
                                        <i data-lucide="star" class="w-4 h-4 text-amber-400 fill-amber-400"></i>
                                        <span class="font-bold text-slate-800">{{ number_format($product->reviews->avg('rating'), 1) }}</span>
                                        <span class="text-xs text-slate-400">({{ $product->reviews->count() }})</span>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs">No reviews</span>
                                @endif
                            </td>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++) <td class="p-4 border-b border-r border-slate-100 bg-slate-50/30"></td> @endfor
                    </tr>

                    <!-- Voltage -->
                    <tr>
                        <td class="p-4 bg-slate-50 border-b border-r border-slate-200 font-bold text-slate-700 sticky left-0 z-10 text-xs">Voltage</td>
                        @foreach($products as $product)
                            <td class="p-4 border-b border-r border-slate-100 text-slate-600">{{ $product->voltage ?: '—' }}</td>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++) <td class="p-4 border-b border-r border-slate-100 bg-slate-50/30"></td> @endfor
                    </tr>

                    <!-- Current -->
                    <tr>
                        <td class="p-4 bg-slate-50 border-b border-r border-slate-200 font-bold text-slate-700 sticky left-0 z-10 text-xs">Current (Amps)</td>
                        @foreach($products as $product)
                            <td class="p-4 border-b border-r border-slate-100 text-slate-600">{{ $product->current ?: '—' }}</td>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++) <td class="p-4 border-b border-r border-slate-100 bg-slate-50/30"></td> @endfor
                    </tr>

                    <!-- Power -->
                    <tr>
                        <td class="p-4 bg-slate-50 border-b border-r border-slate-200 font-bold text-slate-700 sticky left-0 z-10 text-xs">Power (Wattage)</td>
                        @foreach($products as $product)
                            <td class="p-4 border-b border-r border-slate-100 text-slate-600">{{ $product->power ?: '—' }}</td>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++) <td class="p-4 border-b border-r border-slate-100 bg-slate-50/30"></td> @endfor
                    </tr>

                    <!-- Material -->
                    <tr>
                        <td class="p-4 bg-slate-50 border-b border-r border-slate-200 font-bold text-slate-700 sticky left-0 z-10 text-xs">Material</td>
                        @foreach($products as $product)
                            <td class="p-4 border-b border-r border-slate-100 text-slate-600">{{ $product->material ?: '—' }}</td>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++) <td class="p-4 border-b border-r border-slate-100 bg-slate-50/30"></td> @endfor
                    </tr>

                    <!-- Warranty -->
                    <tr>
                        <td class="p-4 bg-slate-50 border-b border-r border-slate-200 font-bold text-slate-700 sticky left-0 z-10 text-xs">Warranty</td>
                        @foreach($products as $product)
                            <td class="p-4 border-b border-r border-slate-100 text-slate-600">{{ $product->warranty_period ?: '—' }}</td>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++) <td class="p-4 border-b border-r border-slate-100 bg-slate-50/30"></td> @endfor
                    </tr>

                    <!-- Availability -->
                    <tr>
                        <td class="p-4 bg-slate-50 border-b border-r border-slate-200 font-bold text-slate-700 sticky left-0 z-10 text-xs rounded-bl-3xl">Availability</td>
                        @foreach($products as $product)
                            <td class="p-4 border-b border-r border-slate-100 text-slate-600 {{ $loop->last ? 'rounded-br-3xl' : '' }}">
                                @if($product->is_in_stock)
                                    <span class="text-emerald-600 font-bold text-xs flex items-center gap-1"><div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div> In Stock</span>
                                @else
                                    <span class="text-rose-500 font-bold text-xs">Out of Stock</span>
                                @endif
                            </td>
                        @endforeach
                        @for($i = $products->count(); $i < 4; $i++) <td class="p-4 border-b border-r border-slate-100 bg-slate-50/30"></td> @endfor
                    </tr>
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
