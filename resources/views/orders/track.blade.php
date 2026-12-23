@extends('layouts.app')

@section('title', 'Track Your Electrical Shipment — Soket Plus')
@section('meta_description', 'Track your Soket Plus order shipment and factory dispatch status across Bangladesh.')


@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-6">
    
    <div class="text-center space-y-2">
        <div class="w-14 h-14 rounded-2xl bg-electric-50 text-electric-600 flex items-center justify-center mx-auto">
            <i data-lucide="truck" class="w-7 h-7"></i>
        </div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Track Your Shipment</h1>
        <p class="text-xs text-slate-500">Enter your order reference code and the phone number or email used during checkout.</p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs">
        <form action="{{ route('orders.track.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Order Reference Number *</label>
                <input 
                    type="text" 
                    name="order_number" 
                    value="{{ old('order_number') }}" 
                    required 
                    placeholder="e.g. SP-2026-ABC123" 
                    class="w-full text-xs p-3 font-mono font-bold tracking-wider uppercase border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Recipient Phone Number or Email *</label>
                <input 
                    type="text" 
                    name="contact" 
                    value="{{ old('contact') }}" 
                    required 
                    placeholder="e.g. +880 1408-992449 or email@domain.com" 
                    class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                >
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2 shadow-md">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Track Order Status</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
