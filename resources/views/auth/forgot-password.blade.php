@extends('layouts.app')

@section('title', 'Forgot Password — Soket Plus')

@section('content')
<div class="max-w-md mx-auto px-4 py-16 space-y-6">
    
    <div class="text-center space-y-2">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Forgot Password?</h1>
        <p class="text-xs text-slate-500">Enter your email or phone number to receive a reset link or code.</p>
    </div>

    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs">
        @if(session('success'))
            <div class="p-4 mb-4 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl border border-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Address or Phone Number *</label>
                <input 
                    type="text" 
                    name="login" 
                    required 
                    class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500"
                    placeholder="customer@example.com or 01XXXXXXXXX"
                >
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-md">
                    Request Reset
                </button>
            </div>
        </form>

        <div class="pt-6 mt-6 border-t border-slate-100 text-center text-xs text-slate-500">
            Remembered your password? 
            <a href="{{ route('login') }}" class="font-bold text-electric-600 hover:underline">Back to Login</a>
        </div>
    </div>

</div>
@endsection
