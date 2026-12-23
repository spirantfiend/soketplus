@extends('layouts.admin')

@section('page_title', 'Payment Methods & Gateway Settings')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Payment Gateways & Accounts</h2>
            <p class="text-xs text-slate-500">Configure Cash on Delivery, Mobile Banking merchant numbers (bKash/Nagad), and Corporate Bank Wire details.</p>
        </div>
    </div>

    <form action="{{ route('admin.payments.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- 1. Cash on Delivery (COD) -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                        <i data-lucide="banknote" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Cash on Delivery (COD)</h3>
                        <p class="text-xs text-slate-500">Customer pays upon physical site delivery and inspection.</p>
                    </div>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="cod_enabled" value="1" {{ $settings['cod_enabled'] ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-600">
                    <span class="text-xs font-bold text-slate-700">Enabled</span>
                </label>
            </div>
            <div class="text-xs text-slate-500 bg-slate-50 p-4 rounded-2xl">
                Orders placed via COD are initially set to <strong class="text-slate-700">Payment: Unpaid</strong>. When dispatch delivers the parcel, store admin marks status as <strong class="text-emerald-700 font-bold">Paid</strong> in the Order Manager.
            </div>
        </div>

        <!-- 2. bKash Mobile Wallet -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-pink-50 text-[#E2136E] flex items-center justify-center font-bold text-base">
                        b
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">bKash Mobile Wallet (Merchant / Personal)</h3>
                        <p class="text-xs text-slate-500">Accept bKash payments directly to company wallet or merchant counter.</p>
                    </div>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="bkash_enabled" value="1" {{ $settings['bkash_enabled'] ? 'checked' : '' }} class="w-4 h-4 rounded text-[#E2136E]">
                    <span class="text-xs font-bold text-slate-700">Enabled</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">bKash Account Number *</label>
                    <input type="text" name="bkash_number" value="{{ $settings['bkash_number'] }}" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl font-mono font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Account Type *</label>
                    <select name="bkash_type" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
                        <option value="Merchant" {{ $settings['bkash_type'] === 'Merchant' ? 'selected' : '' }}>Merchant Account (Counter 1)</option>
                        <option value="Personal" {{ $settings['bkash_type'] === 'Personal' ? 'selected' : '' }}>Personal (Send Money)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Customer Step-by-Step Payment Instructions</label>
                <textarea name="bkash_instructions" rows="2" class="w-full text-xs p-3 border border-slate-200 rounded-xl">{{ $settings['bkash_instructions'] }}</textarea>
            </div>
        </div>

        <!-- 3. Nagad Mobile Wallet -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#F7931E] flex items-center justify-center font-bold text-base">
                        N
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Nagad Mobile Wallet</h3>
                        <p class="text-xs text-slate-500">Accept Nagad wallet transfers and merchant pay.</p>
                    </div>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="nagad_enabled" value="1" {{ $settings['nagad_enabled'] ? 'checked' : '' }} class="w-4 h-4 rounded text-[#F7931E]">
                    <span class="text-xs font-bold text-slate-700">Enabled</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nagad Account Number *</label>
                    <input type="text" name="nagad_number" value="{{ $settings['nagad_number'] }}" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl font-mono font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Instructions for Nagad Customer</label>
                    <input type="text" name="nagad_instructions" value="{{ $settings['nagad_instructions'] }}" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
                </div>
            </div>
        </div>

        <!-- 4. Direct Corporate Bank Wire -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-electric-50 text-electric-600 flex items-center justify-center font-bold">
                        <i data-lucide="building" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Corporate Bank Transfer (City Bank PLC)</h3>
                        <p class="text-xs text-slate-500">For contractors, electrical engineers, and corporate wholesale orders.</p>
                    </div>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="bank_enabled" value="1" {{ $settings['bank_enabled'] ? 'checked' : '' }} class="w-4 h-4 rounded text-electric-600">
                    <span class="text-xs font-bold text-slate-700">Enabled</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bank Name *</label>
                    <input type="text" name="bank_name" value="{{ $settings['bank_name'] }}" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Account Beneficiary Name *</label>
                    <input type="text" name="bank_account_name" value="{{ $settings['bank_account_name'] }}" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Account Number *</label>
                    <input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] }}" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl font-mono font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Branch Name</label>
                    <input type="text" name="bank_branch" value="{{ $settings['bank_branch'] }}" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Routing Number</label>
                    <input type="text" name="bank_routing" value="{{ $settings['bank_routing'] }}" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl font-mono">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="px-6 py-3 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-electric-600/30">
                <i data-lucide="check" class="w-4 h-4"></i>
                <span>Save Payment Settings</span>
            </button>
        </div>
    </form>

</div>
@endsection
