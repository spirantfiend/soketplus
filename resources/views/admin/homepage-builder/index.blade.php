@extends('layouts.admin')

@section('title', 'Homepage Builder')

@section('page_header')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Homepage Builder</h1>
        <p class="text-sm text-slate-500 mt-1">Manage the layout and content of the storefront homepage</p>
    </div>
    <a href="{{ route('admin.homepage-builder.create') }}" class="px-5 py-2.5 bg-electric-600 hover:bg-electric-700 text-white text-sm font-bold rounded-xl transition flex items-center gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Add Section</span>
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
                    <th class="px-6 py-4 font-bold">Section Type</th>
                    <th class="px-6 py-4 font-bold">Content Preview</th>
                    <th class="px-6 py-4 font-bold">Status</th>
                    <th class="px-6 py-4 font-bold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($sections as $section)
                <tr class="hover:bg-slate-50 transition group">
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-600 font-bold">
                            {{ $section->sort_order }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ ucwords(str_replace('_', ' ', $section->section_type)) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="space-y-1">
                            @if($section->title)
                                <div class="font-bold text-slate-800 text-xs">{{ $section->title }}</div>
                            @endif
                            @if($section->subtitle)
                                <div class="text-slate-500 text-xs">{{ Str::limit($section->subtitle, 40) }}</div>
                            @endif
                            @if($section->image)
                                <img loading="lazy" src="{{ asset($section->image) }}" class="h-10 rounded object-cover mt-2" alt="Section Image">
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($section->is_active)
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Active</span>
                        @else
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">Disabled</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.homepage-builder.edit', $section) }}" class="p-2 text-slate-400 hover:text-electric-600 hover:bg-electric-50 rounded-lg transition" title="Edit Section">
                                <i data-lucide="edit-2" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.homepage-builder.destroy', $section) }}" method="POST" onsubmit="return confirm('Delete this section?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete Section">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center space-y-3">
                            <i data-lucide="layout-template" class="w-8 h-8 text-slate-300"></i>
                            <p>No homepage sections added yet.</p>
                            <a href="{{ route('admin.homepage-builder.create') }}" class="text-electric-600 font-bold hover:underline">Add your first section</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
