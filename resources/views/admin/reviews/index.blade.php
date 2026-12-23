@extends('layouts.admin')

@section('page_title', 'Customer Product Reviews & Moderation')

@section('content')
<div class="space-y-6">

    <!-- Header & KPIs -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Customer Reviews</h2>
            <p class="text-xs text-slate-500">Monitor verified customer feedback, rating scores, and publish or moderate testimonials.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 bg-amber-50 text-amber-800 rounded-xl text-xs font-black flex items-center gap-1.5 border border-amber-200">
                <i data-lucide="star" class="w-4 h-4 fill-amber-400 text-amber-400"></i>
                <span>Average: {{ $stats['average_rating'] }} / 5.0</span>
            </span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-black uppercase text-slate-400">Total Reviews</div>
            <div class="text-xl font-black text-slate-900">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-black uppercase text-emerald-600">Approved & Live</div>
            <div class="text-xl font-black text-emerald-600">{{ $stats['approved'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-black uppercase text-amber-600">Pending / Hidden</div>
            <div class="text-xl font-black text-amber-600">{{ $stats['pending'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-[10px] font-black uppercase text-electric-600">Average Rating</div>
            <div class="text-xl font-black text-electric-600">{{ $stats['average_rating'] }} ⭐</div>
        </div>
    </div>

    <!-- Filters & Search Form -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row gap-3 items-center justify-between">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex flex-wrap items-center gap-2 w-full">
            <div class="relative flex-1 min-w-[200px]">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search by customer, email, comment, or product..." 
                    class="w-full text-xs pl-8 pr-4 py-2 border border-slate-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                >
                <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5"></i>
            </div>

            <select name="status" class="text-xs px-3 py-2 border border-slate-200 rounded-xl focus:outline-hidden">
                <option value="">All Statuses</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved Only</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending / Hidden</option>
            </select>

            <select name="rating" class="text-xs px-3 py-2 border border-slate-200 rounded-xl focus:outline-hidden">
                <option value="">All Star Ratings</option>
                <option value="5" {{ request('rating') == 5 ? 'selected' : '' }}>5 Stars</option>
                <option value="4" {{ request('rating') == 4 ? 'selected' : '' }}>4 Stars</option>
                <option value="3" {{ request('rating') == 3 ? 'selected' : '' }}>3 Stars</option>
                <option value="2" {{ request('rating') == 2 ? 'selected' : '' }}>2 Stars</option>
                <option value="1" {{ request('rating') == 1 ? 'selected' : '' }}>1 Star</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'rating']))
                <a href="{{ route('admin.reviews.index') }}" class="px-3 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table of Reviews -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Product</th>
                    <th class="py-4 px-4">Customer</th>
                    <th class="py-4 px-4">Rating</th>
                    <th class="py-4 px-4">Comment</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-4">Date</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($reviews as $r)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            @if($r->product)
                                <a href="{{ route('shop.show', $r->product->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-electric-600 flex items-center gap-1.5">
                                    <span class="truncate max-w-[200px]">{{ $r->product->name }}</span>
                                    <i data-lucide="external-link" class="w-3 h-3 text-slate-400"></i>
                                </a>
                                <div class="text-[10px] text-slate-400 font-mono">SKU: {{ $r->product->sku }}</div>
                            @else
                                <span class="text-slate-400 italic">Product Removed</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-bold text-slate-800">{{ $r->customer_name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $r->customer_email }}</div>
                            @if($r->is_verified_purchase)
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800 mt-1">
                                    <i data-lucide="check" class="w-2.5 h-2.5"></i> Verified Buyer
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center text-amber-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $r->rating ? 'fill-current' : 'text-slate-200' }}"></i>
                                @endfor
                            </div>
                            <span class="text-[10px] text-slate-400 font-bold">({{ $r->rating }}/5)</span>
                        </td>
                        <td class="py-4 px-4 max-w-xs">
                            @if($r->title)
                                <div class="font-bold text-slate-800 mb-1">{{ $r->title }}</div>
                            @endif
                            <p class="text-slate-700 line-clamp-3 leading-relaxed">{{ $r->comment }}</p>
                            @if(!empty($r->images) || $r->video_url)
                                <div class="mt-2 flex items-center gap-2">
                                    @if(!empty($r->images))
                                        <span class="inline-flex items-center gap-1 text-[10px] bg-slate-100 px-1.5 py-0.5 rounded text-slate-600 font-bold"><i data-lucide="image" class="w-3 h-3"></i> {{ count($r->images) }}</span>
                                    @endif
                                    @if($r->video_url)
                                        <span class="inline-flex items-center gap-1 text-[10px] bg-slate-100 px-1.5 py-0.5 rounded text-slate-600 font-bold"><i data-lucide="video" class="w-3 h-3"></i> Video</span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                @if($r->status === 'approved') bg-emerald-100 text-emerald-800
                                @elseif($r->status === 'rejected') bg-rose-100 text-rose-800
                                @elseif($r->status === 'hidden') bg-slate-100 text-slate-800
                                @else bg-amber-100 text-amber-800 @endif">
                                {{ ucfirst($r->status) }}
                            </span>
                            @if($r->is_featured)
                                <span class="block mt-1 text-[9px] font-bold text-flare-500 uppercase tracking-widest"><i data-lucide="sparkles" class="w-2.5 h-2.5 inline"></i> Featured</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-slate-400 whitespace-nowrap">
                            {{ $r->created_at->format('M d, Y') }}
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" @click.away="open = false" type="button" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition flex items-center gap-1 bg-white">
                                        <span class="text-[10px] font-bold">Action</span>
                                        <i data-lucide="chevron-down" class="w-3 h-3"></i>
                                    </button>
                                    
                                    <div x-show="open" x-cloak class="absolute right-0 mt-1 w-32 bg-white border border-slate-200 rounded-xl shadow-lg z-10 py-1 overflow-hidden">
                                        <form action="{{ route('admin.reviews.updateStatus', $r->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="w-full text-left px-3 py-1.5 text-xs text-emerald-600 hover:bg-slate-50 font-bold">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.reviews.updateStatus', $r->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="hidden">
                                            <button type="submit" class="w-full text-left px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-50 font-bold">Hide</button>
                                        </form>
                                        <form action="{{ route('admin.reviews.updateStatus', $r->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="w-full text-left px-3 py-1.5 text-xs text-rose-600 hover:bg-slate-50 font-bold">Reject</button>
                                        </form>
                                    </div>
                                </div>
                                
                                <form action="{{ route('admin.reviews.toggleFeature', $r->id) }}" method="POST">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        title="{{ $r->is_featured ? 'Remove Feature' : 'Feature Review' }}" 
                                        class="p-1.5 rounded-lg border {{ $r->is_featured ? 'border-flare-200 text-flare-600 bg-flare-50' : 'border-slate-200 text-slate-400 hover:bg-slate-50' }} transition"
                                    >
                                        <i data-lucide="star" class="w-4 h-4 {{ $r->is_featured ? 'fill-current' : '' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.reviews.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Permanently delete this customer review?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete Review" class="p-1.5 rounded-lg border border-rose-200 text-rose-500 hover:bg-rose-50 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-xs">
                            No reviews found matching criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($reviews->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
