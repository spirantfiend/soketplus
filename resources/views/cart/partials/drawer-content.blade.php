@if($cart->items->isEmpty())
    <div class="h-64 flex flex-col items-center justify-center text-center p-6 space-y-3">
        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
            <i data-lucide="shopping-bag" class="w-8 h-8"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-800">Your basket is currently empty</h4>
        <p class="text-xs text-slate-500 max-w-xs">Explore our certified switches, sockets, holders, and lighting to begin building your order.</p>
        <a href="{{ route('shop.index') }}" @click="$store.cart.closeDrawer()" class="mt-2 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-electric-600 text-white font-bold text-xs hover:bg-electric-700 transition">
            <span>Browse Products</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($cart->items as $item)
            <div class="flex items-start gap-3 py-3 border-b border-slate-100 last:border-0 group" id="drawer-item-{{ $item->id }}">
                <img loading="lazy" src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : asset('images/products/switch.svg') }}" 
                    alt="{{ $item->product->name }}" 
                    class="w-16 h-16 object-contain rounded-xl border border-slate-200 bg-slate-50 p-1.5 flex-shrink-0"
                >
                <div class="flex-1 min-w-0">
                    <a href="{{ route('shop.show', $item->product->slug) }}" class="text-xs font-bold text-slate-800 hover:text-electric-600 line-clamp-2 transition leading-snug">
                        {{ $item->product->name }}
                    </a>
                    
                    @if($item->variant)
                        <div class="text-[11px] text-electric-600 font-semibold mt-0.5">
                            {{ $item->variant->name }}
                        </div>
                    @endif

                    <div class="text-xs font-bold text-slate-900 mt-1">
                        ৳{{ number_format($item->price, 2) }}
                    </div>

                    <!-- Quantity Stepper & Remove -->
                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center border border-slate-200 rounded-lg bg-slate-50 overflow-hidden">
                            <button 
                                type="button" 
                                class="px-2.5 py-1 text-xs font-bold text-slate-600 hover:bg-slate-200 active:bg-slate-300 transition"
                                onclick="window.updateCartItemQty({{ $item->id }}, {{ $item->quantity - 1 }})"
                                title="Decrease quantity"
                            >-</button>
                            <span class="px-3 py-1 text-xs font-bold text-slate-800 bg-white border-x border-slate-200 min-w-8 text-center">{{ $item->quantity }}</span>
                            <button 
                                type="button" 
                                class="px-2.5 py-1 text-xs font-bold text-slate-600 hover:bg-slate-200 active:bg-slate-300 transition"
                                onclick="window.updateCartItemQty({{ $item->id }}, {{ $item->quantity + 1 }})"
                                title="Increase quantity"
                            >+</button>
                        </div>

                        <button 
                            type="button" 
                            onclick="window.removeCartItem({{ $item->id }})"
                            class="text-slate-400 hover:text-rose-600 text-xs flex items-center gap-1 transition p-1 rounded-md hover:bg-rose-50"
                        >
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            <span>Remove</span>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        async function updateCartItemQty(itemId, newQty) {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            try {
                const res = await fetch('/api/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ item_id: itemId, quantity: newQty }),
                });
                const data = await res.json();
                if (data.success) {
                    Alpine.store('cart').count = data.cart_count;
                    Alpine.store('cart').subtotal = data.cart_subtotal;
                    window.dispatchEvent(new CustomEvent('load-cart-drawer'));
                }
            } catch(e) {
                console.error(e);
            }
        }

        async function removeCartItem(itemId) {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            try {
                const res = await fetch(`/cart/remove/${itemId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    Alpine.store('cart').count = data.cart_count;
                    Alpine.store('cart').subtotal = data.cart_subtotal;
                    window.dispatchEvent(new CustomEvent('load-cart-drawer'));
                    Alpine.store('toast').show('Item removed from basket', 'info');
                }
            } catch(e) {
                console.error(e);
            }
        }
    </script>
@endif
