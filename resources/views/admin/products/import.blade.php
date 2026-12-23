@extends('layouts.admin')

@section('page_title', 'Product Import')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Bulk Import Products</h2>
            <p class="text-xs text-slate-500">Upload a CSV to quickly create or update multiple products.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-2">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Products
        </a>
    </div>

    @if(session('import_errors'))
    <div class="bg-white border border-rose-200 rounded-3xl overflow-hidden shadow-xs">
        <div class="bg-rose-50 px-6 py-4 border-b border-rose-100 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600">
                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
            </div>
            <div>
                <h3 class="font-black text-rose-800 text-sm">Import Errors Detected</h3>
                <p class="text-rose-600 text-xs mt-0.5">Some rows could not be processed due to missing or invalid data.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3">Row</th>
                        <th class="px-6 py-3">Field</th>
                        <th class="px-6 py-3 text-rose-600">Error</th>
                        <th class="px-6 py-3 text-emerald-600">Suggested Fix</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach(session('import_errors') as $err)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-3 font-mono font-bold">{{ $err['row'] }}</td>
                        <td class="px-6 py-3 font-bold text-slate-700">{{ $err['field'] }}</td>
                        <td class="px-6 py-3 text-rose-600">{{ $err['error'] }}</td>
                        <td class="px-6 py-3 text-emerald-600 font-medium">{{ $err['suggested_fix'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4">
            <h4 class="font-bold text-blue-800 text-xs uppercase tracking-wider mb-2">Required CSV Format</h4>
            <p class="text-xs text-blue-700 leading-relaxed mb-4">
                Your CSV must include the exact column headers below. If the product SKU already exists, the product will be <b>updated</b>. If it's new, it will be <b>created</b>.
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach(['SKU*', 'Name*', 'Category', 'Brand', 'Price', 'Sale Price', 'Stock', 'Description', 'Short Description', 'Weight', 'Warranty', 'Status'] as $col)
                    <span class="px-2 py-1 bg-white border border-blue-200 text-blue-800 rounded-lg text-[10px] font-mono font-bold shadow-xs">
                        {{ $col }}
                    </span>
                @endforeach
            </div>
            <p class="text-[10px] text-blue-500 mt-3">* Indicates required field for new products.</p>
        </div>

        <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-2">Select CSV File</label>
                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col items-center justify-center w-full h-48 border-2 border-slate-300 border-dashed rounded-3xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition group relative">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i data-lucide="upload-cloud" class="w-10 h-10 text-slate-400 group-hover:text-electric-500 transition mb-3"></i>
                            <p class="mb-2 text-sm text-slate-600 font-bold"><span class="text-electric-600">Click to upload</span> or drag and drop</p>
                            <p class="text-xs text-slate-500">CSV format only (Max 5MB)</p>
                        </div>
                        <input type="file" name="file" accept=".csv" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required onchange="document.getElementById('file-name').textContent = this.files[0].name;">
                    </label>
                </div>
                <p id="file-name" class="text-center text-xs font-bold text-electric-600 mt-2"></p>
                @error('file')
                    <p class="text-rose-500 text-xs font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition shadow-lg shadow-electric-600/30 flex items-center gap-2">
                    <i data-lucide="play" class="w-4 h-4"></i>
                    <span>Process Import</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
