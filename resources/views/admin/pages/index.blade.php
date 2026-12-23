@extends('layouts.admin')

@section('page_title', 'CMS Static Pages Management')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">CMS Static Pages</h2>
            <p class="text-xs text-slate-500">Manage About Us, Warranty Policy, Terms of Service, and Privacy Policy content.</p>
        </div>
        <a href="{{ route('admin.pages.create') }}" class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Create New Page</span>
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <table class="w-full text-xs text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[10px]">
                <tr>
                    <th class="py-4 px-6">Page Title</th>
                    <th class="py-4 px-4">URL Slug</th>
                    <th class="py-4 px-4">Status</th>
                    <th class="py-4 px-4">Last Modified</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pages as $p)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <a href="{{ route('page.show', $p->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-electric-600 flex items-center gap-1.5">
                                <span>{{ $p->title }}</span>
                                <i data-lucide="external-link" class="w-3 h-3 text-slate-400"></i>
                            </a>
                        </td>
                        <td class="py-4 px-4 font-mono text-slate-500">
                            /page/{{ $p->slug }}
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $p->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $p->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-slate-400 whitespace-nowrap">
                            {{ $p->updated_at->format('M d, Y') }}
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.pages.edit', $p->id) }}" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('admin.pages.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Delete this page?');">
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
                        <td colspan="5" class="py-8 text-center text-slate-400 text-xs">
                            No static pages found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($pages->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $pages->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
