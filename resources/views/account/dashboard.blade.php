@extends('account.layout')

@section('title', 'My Account Dashboard — Soket Plus')

@section('account_content')
<div class="space-y-8">
    
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 border border-slate-700 overflow-hidden">
        <div class="flex items-center gap-4 min-w-0 w-full">
            <div class="w-16 h-16 rounded-full bg-electric-600 text-white flex flex-shrink-0 items-center justify-center font-black text-2xl shadow-lg">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="space-y-0.5 truncate">
                <span class="text-xs text-electric-400 font-bold uppercase tracking-wider block">Client Portal</span>
                <h1 class="text-xl sm:text-2xl font-black truncate" title="{{ $user->name }}">{{ $user->name }}</h1>
                <p class="text-xs text-slate-400 truncate" title="{{ $user->email }}">{{ $user->email }}</p>
            </div>
        </div>

        <div class="flex flex-wrap sm:flex-nowrap items-center gap-4 text-center text-xs w-full lg:w-auto shrink-0">
            <div class="bg-slate-800/80 px-4 py-2.5 rounded-2xl border border-slate-700 flex-1 lg:flex-none">
                <div class="text-lg font-black text-white">{{ $totalOrdersCount }}</div>
                <div class="text-slate-400 text-[10px]">Total Orders</div>
            </div>
            <div class="bg-slate-800/80 px-4 py-2.5 rounded-2xl border border-slate-700">
                <div class="text-lg font-black text-flare-400">৳{{ number_format($totalSpent, 2) }}</div>
                <div class="text-slate-400 text-[10px]">Total Fulfilled</div>
            </div>
        </div>
    </div>

    <!-- Main Grid: Recent Orders + Profile -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Recent Orders -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-base font-black text-slate-900 tracking-tight">Recent Site Orders</h2>
                <a href="{{ route('account.orders') }}" class="text-xs font-bold text-electric-600 hover:text-electric-800">
                    View All Orders &rarr;
                </a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="text-center py-8 text-xs text-slate-500">
                    You haven't placed any orders yet. 
                    <a href="{{ route('shop.index') }}" class="text-electric-600 font-bold hover:underline">Explore electrical supplies</a>
                </div>
            @else
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($recentOrders as $ord)
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 first:pt-0">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900">{{ $ord->order_number }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $ord->status_badge_color }}">
                                        {{ strtoupper($ord->status) }}
                                    </span>
                                </div>
                                <div class="text-slate-400 text-[11px]">
                                    Placed on {{ $ord->created_at->format('M d, Y') }} • {{ $ord->items->count() }} items
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-4">
                                <span class="font-black text-sm text-slate-900">৳{{ number_format($ord->grand_total, 2) }}</span>
                                <a href="{{ route('account.order.detail', $ord->order_number) }}" class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-electric-50 hover:text-electric-600 text-slate-700 font-bold text-xs transition">
                                    Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Profile Details -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
            <h2 class="text-base font-black text-slate-900 tracking-tight pb-3 border-b border-slate-100">
                Profile Information
            </h2>

            <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full p-2.5 border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full p-2.5 border border-slate-300 rounded-xl" placeholder="+880 1408-992449">
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl transition">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection
