@extends('layouts.admin')

@section('page_title', 'Blog & Electrical Installation Guides')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Engineering Blog & Installation Guides</h2>
            <p class="text-xs text-slate-500">Publish electrical wiring diagrams, sizing calculators, switchgear safety manuals, and technical articles.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('guides.index') }}" target="_blank" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                <i data-lucide="external-link" class="w-3.5 h-3.5 text-electric-600"></i>
                <span>View Public Guides</span>
            </a>
            <a href="{{ route('admin.guides.create') }}" class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>New Article</span>
            </a>
        </div>
    </div>

    <!-- Articles Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Article</th>
                    <th class="py-4 px-4">Category</th>
                    <th class="py-4 px-4">Read Time</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-4">Published Date</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($guides as $g)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <a href="{{ route('guides.show', $g->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-electric-600 flex items-center gap-1.5">
                                <span>{{ $g->title }}</span>
                                <i data-lucide="external-link" class="w-3 h-3 text-slate-400"></i>
                            </a>
                            <p class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">{{ $g->summary }}</p>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                {{ $g->category }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-mono text-slate-500">
                            {{ $g->reading_time_minutes }} mins
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $g->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $g->is_published ? 'Live' : 'Draft' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-slate-400 whitespace-nowrap">
                            {{ $g->created_at->format('M d, Y') }}
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.guides.edit', $g->id) }}" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('admin.guides.destroy', $g->id) }}" method="POST" onsubmit="return confirm('Delete this article?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-500 hover:bg-rose-50 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400 text-xs">
                            No articles published yet. Click "New Article" to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($guides->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $guides->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
