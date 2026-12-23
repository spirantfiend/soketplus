@extends('account.layout')

@section('title', 'My Addresses — Soket Plus')

@section('account_content')
<div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <h2 class="text-base font-black text-slate-900 tracking-tight">Saved Addresses</h2>
        <button class="text-xs font-bold bg-electric-600 hover:bg-electric-700 text-white px-4 py-2 rounded-xl transition">
            + Add New Address
        </button>
    </div>

    <div class="text-center py-8 text-xs text-slate-500">
        You don't have any saved addresses yet.
    </div>
</div>
@endsection
