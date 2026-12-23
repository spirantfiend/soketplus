@extends('account.layout')

@section('title', 'My Orders — Soket Plus')

@section('account_content')
<div class="space-y-6">
    
    <div>
        <nav class="flex text-xs text-slate-500 items-center gap-2 mb-2">
            <a href="{{ route('home') }}" class="hover:text-electric-600">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ route('account.dashboard') }}" class="hover:text-electric-600">Account</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-bold text-slate-800">Order History</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Your Order History</h1>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs">
        @if($orders->isEmpty())
            <div class="text-center py-12 text-xs text-slate-500 space-y-3">
                <p>You haven't placed any orders yet.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-electric-600 text-white font-bold hover:bg-electric-700 transition">
                    <span>Browse Catalog</span>
                </a>
            </div>
        @else
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($orders as $ord)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 first:pt-0">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-900">{{ $ord->order_number }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $ord->status_badge_color }}">
                                    {{ strtoupper($ord->status) }}
                                </span>
                            </div>
                            <div class="text-slate-400 text-[11px]">
                                Placed on {{ $ord->created_at->format('M d, Y h:i A') }} • {{ $ord->items->count() }} items
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-6">
                            <span class="font-black text-sm text-slate-900">৳{{ number_format($ord->grand_total, 2) }}</span>
                            <a href="{{ route('account.order.detail', $ord->order_number) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-electric-50 hover:text-electric-600 text-slate-700 font-bold text-xs transition">
                                View Details & Invoice
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
