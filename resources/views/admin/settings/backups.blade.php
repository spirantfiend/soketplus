@extends('layouts.admin')

@section('page_title', 'System Backups')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">System Backups</h2>
            <p class="text-xs text-slate-500">Manage database and file backups. Backups are stored securely off-public.</p>
        </div>

        <form action="{{ route('admin.backups.create') }}" method="POST" class="flex items-center gap-2" onsubmit="return confirm('Generate a new backup? This may take some time depending on size.');">
            @csrf
            <select name="type" class="px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 shadow-sm focus:ring-2 focus:ring-electric-500">
                <option value="database">Database Only (SQL)</option>
                <option value="files">Files Only (Zip)</option>
                <option value="full">Full Backup (Both)</option>
            </select>
            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2">
                <i data-lucide="hard-drive" class="w-4 h-4"></i>
                <span>Generate Backup</span>
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold rounded-2xl flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-2xl flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[10px] uppercase font-black tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Backup File</th>
                        <th class="px-6 py-4 text-right">Size</th>
                        <th class="px-6 py-4">Created At</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($files as $file)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ str_ends_with($file['name'], '.sql') ? 'bg-amber-100 text-amber-600' : 'bg-electric-100 text-electric-600' }}">
                                        <i data-lucide="{{ str_ends_with($file['name'], '.sql') ? 'database' : 'folder-archive' }}" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $file['name'] }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">Stored securely in storage/app/backups</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right font-mono text-xs">
                                {{ $file['size'] }} MB
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-slate-500">
                                {{ $file['date'] }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.backups.download', $file['name']) }}" class="p-2 text-slate-400 hover:text-electric-600 hover:bg-electric-50 rounded-lg transition" title="Download">
                                        <i data-lucide="download" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.backups.destroy', $file['name']) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this backup permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <i data-lucide="hard-drive" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
                                <div class="text-sm font-bold text-slate-500">No backups found</div>
                                <div class="text-xs text-slate-400 mt-1">Generate your first backup to secure your data.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
