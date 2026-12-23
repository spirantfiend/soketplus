@extends('account.layout')

@section('title', 'Order #' . $order->order_number . ' Details — Soket Plus')

@section('account_content')
<div class="space-y-6">
    
    <!-- Breadcrumbs & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <nav class="flex text-xs text-slate-500 items-center gap-2">
            <a href="{{ route('account.dashboard') }}" class="hover:text-electric-600">Account</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('account.orders') }}" class="hover:text-electric-600">Orders</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-bold text-slate-800">{{ $order->order_number }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('account.order.invoice', $order->order_number) }}" target="_blank" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Invoice</span>
            </a>

            @php
                $waNum = \App\Models\Setting::get('whatsapp_number', env('WHATSAPP_NUMBER'));
                if ($waNum) {
                    $waNum = preg_replace('/[^0-9]/', '', $waNum);
                    $waOrderMsg = urlencode("Hi Soket Plus,\nI need support regarding my Order #{$order->order_number}.");
                }
            @endphp
            @if($waNum)
            <a href="https://wa.me/{{ $waNum }}?text={{ $waOrderMsg }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-[#25D366]/10 hover:bg-[#25D366]/20 text-[#25D366] font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                <span>Support</span>
            </a>
            @endif
            
            <form action="{{ route('account.order.reorder', $order->order_number) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-electric-50 hover:bg-electric-100 text-electric-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                    <i data-lucide="repeat" class="w-4 h-4"></i>
                    <span>Reorder</span>
                </button>
            </form>

            @if(in_array($order->status, ['pending', 'confirmed']))
                <form action="{{ route('account.order.cancel', $order->order_number) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                        <span>Cancel Order</span>
                    </button>
                </form>
            @endif

            @if($order->status === 'delivered')
                <a href="{{ route('account.order.return.create', $order->id) }}" class="px-4 py-2 bg-orange-50 hover:bg-orange-100 text-orange-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    <span>Request Return / Refund</span>
                </a>
            @endif
            @endif
        </div>
    </div>

    <!-- Order Timeline / Tracking -->
    @php
        $timelineSteps = [
            'pending' => 'Order Placed',
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'packed' => 'Packed',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
        ];
        $isCancelledFlow = in_array($order->status, ['cancelled', 'failed', 'returned', 'refund_requested', 'refunded']);
        
        $currentStepIndex = array_search($order->status, array_keys($timelineSteps));
        if ($currentStepIndex === false) $currentStepIndex = -1;
    @endphp

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs">
        <h3 class="text-sm font-black text-slate-900 mb-6">Order Status</h3>
        
        @if($isCancelledFlow)
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                Order Status: {{ $order->formatted_status }}
            </div>
        @else
            <div class="relative">
                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded-full bg-slate-100">
                    <div style="width: {{ $currentStepIndex >= 0 ? ($currentStepIndex / (count($timelineSteps) - 1)) * 100 : 0 }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-electric-600 transition-all duration-500"></div>
                </div>
                <div class="flex justify-between w-full text-[10px] sm:text-xs font-bold text-slate-400">
                    @foreach($timelineSteps as $key => $label)
                        @php
                            $stepIndex = $loop->index;
                            $isActive = $stepIndex <= $currentStepIndex;
                        @endphp
                        <div class="flex flex-col items-center gap-1 w-1/6">
                            <div class="w-4 h-4 rounded-full border-2 {{ $isActive ? 'bg-electric-600 border-electric-600 text-white' : 'bg-white border-slate-200' }} flex items-center justify-center z-10 -mt-7 shadow-xs transition-colors">
                                @if($isActive) <i data-lucide="check" class="w-2.5 h-2.5"></i> @endif
                            </div>
                            <span class="{{ $isActive ? 'text-electric-700' : '' }} text-center hidden sm:block">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Order Summary Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-xs text-slate-400">Order Reference</span>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $order->order_number }}</h1>
                <div class="text-xs text-slate-500 mt-0.5">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</div>
            </div>

            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_color }}">
                    {{ strtoupper($order->status) }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                    Payment: {{ strtoupper($order->payment_status) }}
                </span>
            </div>
        </div>

        <!-- Shipping & Recipient Details -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs bg-slate-50 p-5 rounded-2xl border border-slate-100">
            <div>
                <h4 class="font-bold text-slate-800 uppercase tracking-wider mb-2">Delivery Destination</h4>
                <p class="text-slate-600 font-medium">{{ $order->customer_name }}</p>
                <p class="text-slate-500">{{ $order->address_line1 }}</p>
                @if($order->address_line2) <p class="text-slate-500">{{ $order->address_line2 }}</p> @endif
                <p class="text-slate-500">{{ $order->city }} {{ $order->postal_code ? '- ' . $order->postal_code : '' }}</p>
                <p class="text-slate-500 mt-1">Contact: {{ $order->customer_phone }}</p>
            </div>

            <div>
                <h4 class="font-bold text-slate-800 uppercase tracking-wider mb-2">Payment & Logistics</h4>
                <p class="text-slate-600">Method: <strong>{{ strtoupper($order->payment_method) }}</strong></p>
                @if($order->tracking_number)
                    <p class="text-slate-600 mt-1">Carrier: <strong>{{ $order->courier_name }}</strong></p>
                    <p class="text-slate-600">Tracking Code: <strong class="font-mono">{{ $order->tracking_number }}</strong></p>
                @endif
                @if($order->company_name)
                    <p class="text-slate-600 mt-2 font-bold">B2B Billing: {{ $order->company_name }} (BIN: {{ $order->company_vat_number }})</p>
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <div class="divide-y divide-slate-100 text-xs">
            @foreach($order->items as $item)
                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img loading="lazy" src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : asset('images/products/switch.svg') }}" 
                            alt="{{ $item->product_name }}" 
                            class="w-12 h-12 rounded-xl object-contain bg-slate-50 border border-slate-200 p-1 flex-shrink-0"
                        >
                        <div>
                            <div class="font-bold text-slate-800">{{ $item->product_name }}</div>
                            @if($item->variant_name)
                                <div class="text-[10px] text-electric-600">{{ $item->variant_name }}</div>
                            @endif
                            <div class="text-[10px] text-slate-400">Qty: {{ $item->quantity }} × ৳{{ number_format($item->unit_price, 2) }}</div>
                        </div>
                    </div>
                    <div class="text-right font-bold text-slate-900">
                        ৳{{ number_format($item->total_price, 2) }}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Total Breakdown -->
        <div class="pt-4 border-t border-slate-100 space-y-1.5 text-xs text-right max-w-xs ml-auto">
            <div class="flex justify-between text-slate-600">
                <span>Subtotal:</span>
                <span class="font-bold">৳{{ number_format($order->subtotal, 2) }}</span>
            </div>
            @if($order->discount_amount > 0)
                <div class="flex justify-between text-emerald-600 font-bold">
                    <span>Discount:</span>
                    <span>-৳{{ number_format($order->discount_amount, 2) }}</span>
                </div>
            @endif
            <div class="flex justify-between text-slate-600">
                <span>Shipping Fee:</span>
                <span class="font-bold">{{ $order->shipping_cost == 0 ? 'FREE' : '৳' . number_format($order->shipping_cost, 2) }}</span>
            </div>
            <div class="pt-2 border-t border-slate-200 flex justify-between items-baseline text-sm font-black text-slate-900">
                <span>Grand Total:</span>
                <span class="text-lg text-electric-600">৳{{ number_format($order->grand_total, 2) }}</span>
            </div>
        </div>

    </div>

</div>
@endsection
