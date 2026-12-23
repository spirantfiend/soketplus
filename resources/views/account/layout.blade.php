@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Sidebar Navigation -->
        <div class="lg:col-span-3 bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4 lg:sticky lg:top-24">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-full bg-electric-600 text-white flex items-center justify-center font-black text-sm shadow-md">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-bold text-sm text-slate-900">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] text-slate-500">Client Portal</div>
                </div>
            </div>

            <nav class="space-y-1 text-xs font-bold text-slate-600">
                <a href="{{ route('account.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-50 transition {{ request()->routeIs('account.dashboard') ? 'bg-electric-50 text-electric-600' : '' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Overview
                </a>
                <a href="{{ route('account.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-50 transition {{ request()->routeIs('account.orders', 'account.order.*') ? 'bg-electric-50 text-electric-600' : '' }}">
                    <i data-lucide="package" class="w-4 h-4"></i> Orders
                </a>
                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-50 transition {{ request()->routeIs('wishlist.*') ? 'bg-electric-50 text-electric-600' : '' }}">
                    <i data-lucide="heart" class="w-4 h-4"></i> Wishlist
                </a>
                <a href="{{ route('account.addresses') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-50 transition {{ request()->routeIs('account.addresses') ? 'bg-electric-50 text-electric-600' : '' }}">
                    <i data-lucide="map-pin" class="w-4 h-4"></i> Addresses
                </a>
                <a href="{{ route('account.reviews') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-50 transition {{ request()->routeIs('account.reviews') ? 'bg-electric-50 text-electric-600' : '' }}">
                    <i data-lucide="star" class="w-4 h-4"></i> Reviews
                </a>
                <a href="{{ route('account.coupons') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-50 transition {{ request()->routeIs('account.coupons') ? 'bg-electric-50 text-electric-600' : '' }}">
                    <i data-lucide="ticket" class="w-4 h-4"></i> Coupons
                </a>
                <a href="{{ route('account.notifications') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-50 transition {{ request()->routeIs('account.notifications') ? 'bg-electric-50 text-electric-600' : '' }}">
                    <i data-lucide="bell" class="w-4 h-4"></i> Notifications
                </a>
                
                <hr class="my-4 border-slate-100">
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-rose-50 hover:text-rose-600 transition text-left">
                        <i data-lucide="log-out" class="w-4 h-4"></i> Logout
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content Area -->
        <div class="lg:col-span-9 space-y-6">
            @yield('account_content')
        </div>
    </div>
</div>
@endsection
