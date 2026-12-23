@extends('layouts.admin')

@section('page_title', 'Media & Asset Library')

@section('content')
<div class="space-y-8" x-data="{ uploadModal: false, previewModal: false, previewUrl: '', previewName: '', previewId: '', previewAlt: '', copiedMsg: false }">

    <!-- Header & Upload Trigger -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Digital Assets & Media Library</h2>
            <p class="text-xs text-slate-500">Manage high-resolution product photography, catalog graphics, technical drawings, and banners.</p>
        </div>

        <button 
            type="button" 
            @click="uploadModal = true" 
            class="px-4 py-2.5 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-1.5"
        >
            <i data-lucide="upload-cloud" class="w-4 h-4"></i>
            <span>Upload New Asset</span>
        </button>
    </div>

    <!-- Storage Statistics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Total Assets</span>
            <div class="mt-2 text-2xl font-black text-slate-900">{{ number_format($stats['total_files']) }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Files across public media directories</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Total Storage</span>
            <div class="mt-2 text-2xl font-black text-slate-900">{{ $stats['total_size_mb'] }} MB</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Aggregated disk footprint</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Active Folder</span>
            <div class="mt-2 text-2xl font-black text-electric-600 uppercase">{{ $folder }}</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Current directory filter</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
            <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wider">Accepted Formats</span>
            <div class="mt-2 text-xs font-black text-slate-700 uppercase">WEBP, PNG, SVG, JPG, PDF</div>
            <p class="text-[10px] text-slate-400 mt-0.5">Optimized for web & print</p>
        </div>
    </div>

    <!-- Filter & Folder Tabs -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-1.5 overflow-x-auto w-full md:w-auto">
            <a href="{{ route('admin.media.index', ['folder' => 'all']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $folder === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                All Folders
            </a>
            <a href="{{ route('admin.media.index', ['folder' => 'products']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $folder === 'products' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                📦 Products
            </a>
            <a href="{{ route('admin.media.index', ['folder' => 'brands']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $folder === 'brands' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                🏷️ Brands & Logos
            </a>
            <a href="{{ route('admin.media.index', ['folder' => 'uploads']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $folder === 'uploads' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                📁 Custom Uploads
            </a>
        </div>

        <form method="GET" action="{{ route('admin.media.index') }}" class="flex items-center gap-2 w-full md:w-auto">
            <input type="hidden" name="folder" value="{{ $folder }}">
            <div class="relative flex-1 md:w-64">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search file name..." 
                    class="w-full pl-9 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-electric-500"
                >
            </div>
            <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white text-xs font-bold rounded-xl">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.media.index', ['folder' => $folder]) }}" class="px-2.5 py-1.5 bg-slate-100 text-slate-600 text-xs font-bold rounded-xl">Clear</a>
            @endif
        </form>
    </div>

    <!-- Media Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($allFiles as $file)
            <div class="group bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between">
                
                <!-- Preview Area -->
                <div 
                    class="aspect-square bg-slate-50 flex items-center justify-center p-3 relative cursor-pointer overflow-hidden border-b border-slate-100"
                    @click="previewUrl = '{{ $file['url'] }}'; previewName = '{{ $file['name'] }}'; previewId = '{{ $file['id'] }}'; previewAlt = '{{ $file['alt_text'] ?? '' }}'; previewModal = true;"
                >
                    @if($file['is_image'])
                        <img loading="lazy" src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-300">
                    @elseif($file['extension'] === 'pdf')
                        <div class="text-rose-500 flex flex-col items-center">
                            <i data-lucide="file-text" class="w-10 h-10"></i>
                            <span class="text-[10px] font-black uppercase mt-1">PDF</span>
                        </div>
                    @else
                        <div class="text-slate-400 flex flex-col items-center">
                            <i data-lucide="file" class="w-10 h-10"></i>
                            <span class="text-[10px] font-black uppercase mt-1">{{ $file['extension'] }}</span>
                        </div>
                    @endif

                    <span class="absolute top-2 right-2 px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-slate-900/80 text-white backdrop-blur-xs">
                        {{ $file['extension'] }}
                    </span>
                </div>

                <!-- Info & Actions -->
                <div class="p-3 space-y-2">
                    <p class="text-xs font-bold text-slate-900 truncate" title="{{ $file['name'] }}">
                        {{ $file['name'] }}
                    </p>
                                        <div class="flex items-center justify-between text-[10px] text-slate-400">
                        <span>{{ $file['size'] }} KB</span>
                        @if($file['width'])
                            <span class="font-mono">{{ $file['width'] }}x{{ $file['height'] }}</span>
                        @else
                            <span class="uppercase font-mono text-[9px] text-slate-500">{{ $file['folder'] }}</span>
                        @endif
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-1">
                        <!-- Copy URL Button -->
                        <button 
                            type="button" 
                            @click="navigator.clipboard.writeText('{{ $file['url'] }}'); copiedMsg = true; setTimeout(() => copiedMsg = false, 2000);"
                            class="flex-1 py-1 px-2 bg-slate-100 hover:bg-electric-50 hover:text-electric-600 rounded-lg text-[10px] font-bold text-slate-700 transition flex items-center justify-center gap-1"
                            title="Copy Direct URL"
                        >
                            <i data-lucide="copy" class="w-3 h-3"></i>
                            <span>Copy URL</span>
                        </button>

                        <!-- Delete Button -->
                        @if(!in_array($file['name'], ['logo.png', 'favicon.png']))
                            <form action="{{ route('admin.media.destroy') }}" method="POST" onsubmit="return confirm('Delete this media file?');">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="path" value="{{ $file['relative_path'] }}">
                                <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 rounded-lg transition" title="Delete Asset">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full py-16 text-center text-slate-400 bg-white rounded-3xl border border-slate-200">
                <i data-lucide="image" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                <p class="font-bold text-xs">No media files found in this folder.</p>
            </div>
        @endforelse
    </div>

    <!-- Upload Modal -->
    <div 
        x-show="uploadModal" 
        x-cloak 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4"
    >
        <div 
            @click.outside="uploadModal = false"
            class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-slate-100 space-y-6"
        >
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-black text-slate-900 text-base">Upload Media Asset</h3>
                    <p class="text-xs text-slate-500">Supports PNG, WEBP, SVG, JPG, and PDF (Max 10MB)</p>
                </div>
                <button @click="uploadModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Target Directory</label>
                    <select name="target_folder" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:ring-2 focus:ring-electric-500">
                        <option value="uploads">📁 /images/uploads (General Content & CMS)</option>
                        <option value="products">📦 /images/products (Product Photography)</option>
                        <option value="brands">🏷️ /images/brands (Manufacturer & Badges)</option>
                    </select>
                </div>

                                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Select File</label>
                    <input 
                        type="file" 
                        name="media_file" 
                        required 
                        accept="image/png,image/jpeg,image/webp,image/svg+xml,application/pdf"
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white"
                    >
                </div>
                
                <div class="flex items-center gap-2 mt-2">
                    <input type="checkbox" name="convert_to_webp" id="convert_to_webp" value="1" class="w-4 h-4 text-electric-600 rounded border-slate-300 focus:ring-electric-500">
                    <label for="convert_to_webp" class="text-xs font-bold text-slate-700">Convert image to WebP (Recommended)</label>
                </div>

                <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                    <button type="button" @click="uploadModal = false" class="px-4 py-2.5 rounded-xl font-bold text-xs text-slate-600 hover:bg-slate-100 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-xs text-white bg-electric-600 hover:bg-electric-700 shadow-md transition">
                        Upload Asset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Preview Modal -->
    <div 
        x-show="previewModal" 
        x-cloak 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-4"
    >
        <div 
            @click.outside="previewModal = false"
            class="bg-white rounded-3xl p-6 max-w-2xl w-full shadow-2xl border border-slate-100 space-y-4"
        >
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <span class="font-bold text-xs text-slate-800 truncate max-w-md" x-text="previewName"></span>
                <button @click="previewModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="bg-slate-50 rounded-2xl p-4 flex items-center justify-center max-h-[60vh] overflow-hidden">
                <img :src="previewUrl" class="max-h-full max-w-full object-contain rounded-lg">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <!-- Metadata Form -->
                <form action="{{ route('admin.media.metadata') }}" method="POST" class="space-y-2">
                    @csrf
                    <input type="hidden" name="id" :value="previewId">
                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-500">Alt Text</label>
                    <div class="flex gap-2">
                        <input type="text" name="alt_text" :value="previewAlt" placeholder="Image description..." class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-800">
                        <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white text-xs font-bold rounded-lg whitespace-nowrap">Save</button>
                    </div>
                </form>

                <!-- Rename Form -->
                <form action="{{ route('admin.media.rename') }}" method="POST" class="space-y-2">
                    @csrf
                    <input type="hidden" name="id" :value="previewId">
                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-500">Rename File</label>
                    <div class="flex gap-2">
                        <input type="text" name="new_name" :value="previewName" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-800">
                        <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white text-xs font-bold rounded-lg whitespace-nowrap">Rename</button>
                    </div>
                </form>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <input type="text" :value="previewUrl" readonly class="px-3 py-1.5 bg-slate-100 border border-slate-200 rounded-lg text-xs font-mono text-slate-600 w-3/4">
                <button 
                    type="button" 
                    @click="navigator.clipboard.writeText(previewUrl); copiedMsg = true; setTimeout(() => copiedMsg = false, 2000);"
                    class="px-4 py-1.5 bg-electric-600 hover:bg-electric-700 text-white rounded-lg text-xs font-bold transition"
                >
                    Copy URL
                </button>
            </div>
        </div>
    </div>

    <!-- Copied Notification Toast -->
    <div 
        x-show="copiedMsg" 
        x-transition 
        x-cloak 
        class="fixed bottom-6 left-6 z-50 px-4 py-3 bg-slate-900 text-white text-xs font-bold rounded-2xl shadow-xl flex items-center gap-2"
    >
        <i data-lucide="check" class="w-4 h-4 text-emerald-400"></i>
        <span>Direct URL copied to clipboard!</span>
    </div>

</div>
@endsection
