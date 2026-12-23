@extends('layouts.admin')

@section('title', 'Banner Management')

@section('page_header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Banners</h1>
        <p class="text-sm text-slate-500 mt-1">Manage promotional and hero banners across the site.</p>
    </div>
    <a href="{{ route('admin.banners.create') }}" class="px-5 py-2.5 bg-electric-600 hover:bg-electric-700 text-white text-sm font-bold rounded-xl transition flex items-center gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Add Banner</span>
    </a>
</div>
@endsection

@section('content')
<div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 font-bold">Sort</th>
                    <th class="px-6 py-4 font-bold">Image</th>
                    <th class="px-6 py-4 font-bold">Content</th>
                    <th class="px-6 py-4 font-bold">Schedule</th>
                    <th class="px-6 py-4 font-bold">Status</th>
                    <th class="px-6 py-4 font-bold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($banners as $banner)
                <tr class="hover:bg-slate-50 transition group">
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-600 font-bold">
                            {{ $banner->sort_order }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($banner->desktop_image)
                            <img loading="lazy" src="{{ asset($banner->desktop_image) }}" class="h-12 w-20 object-cover rounded shadow-sm border border-slate-200" alt="Banner">
                        @else
                            <div class="h-12 w-20 bg-slate-100 rounded border border-slate-200 flex items-center justify-center text-slate-400">
                                <i data-lucide="image" class="w-5 h-5"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ $banner->title ?: 'No Title' }}</div>
                        @if($banner->subtitle)
                            <div class="text-xs text-slate-500 mt-1">{{ Str::limit($banner->subtitle, 40) }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-600 space-y-1">
                        @if($banner->start_date)
                            <div><span class="font-bold text-slate-500">From:</span> {{ $banner->start_date->format('M d, Y') }}</div>
                        @else
                            <div class="text-slate-400">No start date</div>
                        @endif
                        
                        @if($banner->end_date)
                            <div><span class="font-bold text-slate-500">To:</span> {{ $banner->end_date->format('M d, Y') }}</div>
                        @else
                            <div class="text-slate-400">No end date</div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-bold transition border {{ $banner->status ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200' }}">
                                {{ $banner->status ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="p-2 text-slate-400 hover:text-electric-600 hover:bg-electric-50 rounded-lg transition" title="Edit Banner">
                                <i data-lucide="edit-2" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete Banner">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center space-y-3">
                            <i data-lucide="image" class="w-8 h-8 text-slate-300"></i>
                            <p>No banners added yet.</p>
                            <a href="{{ route('admin.banners.create') }}" class="text-electric-600 font-bold hover:underline">Create a banner</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
