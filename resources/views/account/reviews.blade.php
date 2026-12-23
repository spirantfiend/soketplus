@extends('account.layout')

@section('title', 'My Reviews — Soket Plus')

@section('account_content')
<div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
    <div class="pb-3 border-b border-slate-100">
        <h2 class="text-base font-black text-slate-900 tracking-tight">My Product Reviews</h2>
    </div>

    @if(isset($reviews) && $reviews->isNotEmpty())
        <div class="divide-y divide-slate-100 text-xs">
            @foreach($reviews as $review)
                <div class="py-4">
                    <div class="font-bold text-slate-900">{{ $review->product->name ?? 'Unknown Product' }}</div>
                    <div class="flex text-amber-400 my-1">
                        @for($i=0; $i<$review->rating; $i++) <i data-lucide="star" class="w-3 h-3 fill-current"></i> @endfor
                    </div>
                    <p class="text-slate-600">{{ $review->comment }}</p>
                </div>
            @endforeach
        </div>
        {{ $reviews->links() }}
    @else
        <div class="text-center py-8 text-xs text-slate-500">
            You haven't submitted any product reviews yet.
        </div>
    @endif
</div>
@endsection
