@extends('layouts.app')

@section('title', 'Customer Sign In — Soket Plus')

@section('content')
<div class="max-w-md mx-auto px-4 py-16 space-y-6">
    
    <div class="text-center space-y-2">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Sign In to Your Account</h1>
        <p class="text-xs text-slate-500">Access your order history, saved site addresses, and quote requests.</p>
    </div>

    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs">
        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Address or Phone Number *</label>
                <input 
                    type="text" 
                    name="login" 
                    value="{{ old('login') }}" 
                    required 
                    class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                    placeholder="customer@example.com or 01XXXXXXXXX"
                >
                @error('login')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password *</label>
                <input 
                    type="password" 
                    name="password" 
                    required 
                    class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                    placeholder="••••••••"
                >
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-electric-600 rounded border-slate-300">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="font-bold text-electric-600 hover:underline">Forgot password?</a>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-md">
                    Sign In
                </button>
            </div>
        </form>

        <div class="pt-6 mt-6 border-t border-slate-100 text-center text-xs text-slate-500">
            Don't have an account yet? 
            <a href="{{ route('register') }}" class="font-bold text-electric-600 hover:underline">Create Account</a>
        </div>
    </div>

</div>
@endsection
