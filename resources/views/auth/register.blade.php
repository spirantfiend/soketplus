@extends('layouts.app')

@section('title', 'Create Customer Account — Soket Plus')

@section('content')
<div class="max-w-md mx-auto px-4 py-16 space-y-6">
    
    <div class="text-center space-y-2">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Create an Account</h1>
        <p class="text-xs text-slate-500">Fast checkout, order tracking, and contractor quote access.</p>
    </div>

    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs">
        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Full Name / Engineer *</label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required 
                    class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                    placeholder="e.g. Tanvir Ahmed"
                >
                @error('name')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                    placeholder="customer@example.com"
                >
                @error('email')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Phone Number (Optional)</label>
                <input 
                    type="text" 
                    name="phone" 
                    value="{{ old('phone') }}" 
                    class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                    placeholder="01XXXXXXXXX"
                >
                @error('phone')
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
                    placeholder="Minimum 8 characters"
                >
                @error('password')
                    <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Confirm Password *</label>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    required 
                    class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                    placeholder="Re-enter password"
                >
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-md">
                    Complete Registration
                </button>
            </div>
        </form>

        <div class="pt-6 mt-6 border-t border-slate-100 text-center text-xs text-slate-500">
            Already have an account? 
            <a href="{{ route('login') }}" class="font-bold text-electric-600 hover:underline">Sign In</a>
        </div>
    </div>

</div>
@endsection
