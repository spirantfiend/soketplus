@extends('layouts.app')

@section('title', 'Shipment Status #' . $order->order_number . ' — Soket Plus')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    
    <!-- Title & Back -->
    <div class="flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">Live Shipment Telemetry</span>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Order #{{ $order->order_number }}</h1>
        </div>
        <a href="{{ route('orders.track') }}" class="text-xs font-bold text-slate-600 hover:text-electric-600 flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Track Another</span>
        </a>
    </div>

    <!-- Status Timeline Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-8">
        
        <!-- Status Header Badge -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-6 border-b border-slate-100">
            <div>
                <span class="text-xs text-slate-400">Current Fulfillment State:</span>
                <div class="text-lg font-black text-slate-900 mt-0.5">{{ $order->formatted_status }}</div>
            </div>

            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_color }}">
                    {{ strtoupper($order->status) }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                    Payment: {{ strtoupper($order->payment_status) }}
                </span>
            </div>
        </div>

        <!-- Visual 6-Step Timeline -->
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

        @if($isCancelledFlow)
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                Shipment Status: {{ $order->formatted_status }}
            </div>
        @else
            <div class="relative py-4">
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
                            <div class="w-5 h-5 rounded-full border-2 {{ $isActive ? 'bg-electric-600 border-electric-600 text-white' : 'bg-white border-slate-200' }} flex items-center justify-center z-10 -mt-[1.35rem] shadow-xs transition-colors">
                                @if($isActive) <i data-lucide="check" class="w-3 h-3"></i> @endif
                            </div>
                            <span class="{{ $isActive ? 'text-electric-700' : '' }} text-center mt-1 hidden sm:block">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Courier Tracking Info if assigned -->
        @if($order->tracking_number)
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs space-y-1">
                <div class="font-bold text-slate-700 flex items-center gap-1.5">
                    <i data-lucide="map-pin" class="w-4 h-4 text-flare-600"></i>
                    <span>Logistics Carrier: {{ $order->courier_name ?: 'Standard Site Courier' }}</span>
                </div>
                <div class="text-slate-500">
                    Tracking Waybill Number: <strong class="font-mono text-slate-800">{{ $order->tracking_number }}</strong>
                </div>
            </div>
        @endif

        <!-- Order Items Detail -->
        <div class="pt-6 border-t border-slate-100 space-y-3">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">Parcels Included in Shipment</h3>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between py-3">
                        <div class="flex items-center gap-3">
                            <img loading="lazy" src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : asset('images/products/switch.svg') }}" 
                                alt="{{ $item->product_name }}" 
                                class="w-12 h-12 rounded-xl object-contain bg-slate-50 border border-slate-200 p-1 flex-shrink-0"
                            >
                            <div>
                                <div class="font-bold text-slate-800">{{ $item->product_name }}</div>
                                @if($item->variant_name)
                                    <div class="text-[11px] text-electric-600">{{ $item->variant_name }}</div>
                                @endif
                                <div class="text-[11px] text-slate-400">Qty: {{ $item->quantity }} units</div>
                            </div>
                        </div>
                        <div class="text-right font-bold text-slate-900">
                            ৳{{ number_format($item->total_price, 2) }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection
