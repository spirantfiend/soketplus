<?php

$content = file_get_contents('resources/views/admin/media/index.blade.php');

$uploadModalReplace = <<<'HTML'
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
HTML;
$content = str_replace(
    '<div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1">Select File</label>
                    <input 
                        type="file" 
                        name="media_file" 
                        required 
                        accept="image/png,image/jpeg,image/webp,image/svg+xml,application/pdf"
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white"
                    >
                </div>',
    $uploadModalReplace,
    $content
);

$gridInfoReplace = <<<'HTML'
                    <div class="flex items-center justify-between text-[10px] text-slate-400">
                        <span>{{ $file['size'] }} KB</span>
                        @if($file['width'])
                            <span class="font-mono">{{ $file['width'] }}x{{ $file['height'] }}</span>
                        @else
                            <span class="uppercase font-mono text-[9px] text-slate-500">{{ $file['folder'] }}</span>
                        @endif
                    </div>
HTML;
$content = preg_replace('/<div class="flex items-center justify-between text-\[10px\] text-slate-400">.*?<\/div>/s', $gridInfoReplace, $content, 1);

$content = str_replace(
    'previewUrl: \'\', previewName: \'\', copiedMsg: false }',
    'previewUrl: \'\', previewName: \'\', previewId: \'\', previewAlt: \'\', copiedMsg: false }',
    $content
);

$previewTriggerOld = '@click="previewUrl = \'{{ $file[\'url\'] }}\'; previewName = \'{{ $file[\'name\'] }}\'; previewModal = true;"';
$previewTriggerNew = '@click="previewUrl = \'{{ $file[\'url\'] }}\'; previewName = \'{{ $file[\'name\'] }}\'; previewId = \'{{ $file[\'id\'] }}\'; previewAlt = \'{{ $file[\'alt_text\'] ?? \'\' }}\'; previewModal = true;"';
$content = str_replace($previewTriggerOld, $previewTriggerNew, $content);

$previewModalOld = <<<'HTML'
            <div class="flex items-center justify-between pt-2">
                <input type="text" :value="previewUrl" readonly class="px-3 py-1.5 bg-slate-100 border border-slate-200 rounded-lg text-xs font-mono text-slate-600 w-3/4">
                <button 
                    type="button" 
                    @click="navigator.clipboard.writeText(previewUrl); copiedMsg = true; setTimeout(() => copiedMsg = false, 2000);"
                    class="px-4 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-bold transition"
                >
                    Copy URL
                </button>
            </div>
HTML;

$previewModalNew = <<<'HTML'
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
HTML;

$content = str_replace($previewModalOld, $previewModalNew, $content);

file_put_contents('resources/views/admin/media/index.blade.php', $content);
