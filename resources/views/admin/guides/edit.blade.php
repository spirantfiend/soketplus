@extends('layouts.admin')

@section('page_title', 'Edit Guide — ' . $guide->title)

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<style>
    .ql-toolbar.ql-snow {
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        border-color: #e2e8f0;
        background-color: #f8fafc;
        padding: 0.75rem;
    }
    .ql-container.ql-snow {
        border-bottom-left-radius: 1rem;
        border-bottom-right-radius: 1rem;
        border-color: #e2e8f0;
        min-height: 400px;
        font-family: inherit;
        font-size: 0.925rem;
        background-color: #ffffff;
    }
    .ql-editor {
        min-height: 400px;
        line-height: 1.7;
    }
    .ql-snow .ql-picker.ql-header {
        width: 110px;
    }
    .ql-snow .ql-picker.ql-size {
        width: 90px;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Edit Article</h2>
            <p class="text-xs text-slate-500">Update guide content, customize typography, title hierarchy, and alignment.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('guides.show', $guide->slug) }}" target="_blank" class="px-3.5 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 flex items-center gap-1.5">
                <i data-lucide="external-link" class="w-3.5 h-3.5 text-electric-600"></i>
                <span>View on Site</span>
            </a>
            <a href="{{ route('admin.guides.index') }}" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">
                &larr; Back
            </a>
        </div>
    </div>

    <form id="guideEditForm" action="{{ route('admin.guides.update', $guide->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Article Title *</label>
            <input type="text" name="title" value="{{ old('title', $guide->title) }}" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-electric-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                <select name="category" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
                    <option value="Installation Guide" {{ $guide->category === 'Installation Guide' ? 'selected' : '' }}>Installation Guide</option>
                    <option value="Sizing & Calculations" {{ $guide->category === 'Sizing & Calculations' ? 'selected' : '' }}>Sizing & Calculations</option>
                    <option value="Safety & Compliance" {{ $guide->category === 'Safety & Compliance' ? 'selected' : '' }}>Safety & Compliance</option>
                    <option value="Switchgear" {{ $guide->category === 'Switchgear' ? 'selected' : '' }}>Switchgear</option>
                    <option value="LED Lighting" {{ $guide->category === 'LED Lighting' ? 'selected' : '' }}>LED Lighting</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Estimated Reading Time (Minutes) *</label>
                <input type="number" name="reading_time_minutes" id="reading_time_input" value="{{ old('reading_time_minutes', $guide->reading_time_minutes) }}" required min="1" max="60" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Summary / SEO Excerpt *</label>
            <textarea name="summary" rows="2" required class="w-full text-xs p-3 border border-slate-200 rounded-xl">{{ old('summary', $guide->summary) }}</textarea>
        </div>

        <!-- Rich Word Customization Editor -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="block text-xs font-bold text-slate-700">Full Article Content & Word Customization *</label>
                <div class="flex items-center gap-3 text-[11px] text-slate-400 font-mono">
                    <span id="wordCount">0 words</span>
                    <span>•</span>
                    <span id="charCount">0 characters</span>
                </div>
            </div>

            <!-- Quill Editor Container -->
            <div id="quillEditor"></div>
            <textarea name="content" id="hiddenContent" class="hidden">{{ old('content', $guide->content) }}</textarea>
            <p class="text-[10px] text-slate-400 mt-1">Use the formatting bar to customize headers, fonts, sizes, alignments, text colors, bullet lists, and quotes.</p>
        </div>

        <div class="flex items-center gap-6 pt-2">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_published" value="1" {{ $guide->is_published ? 'checked' : '' }} class="w-4 h-4 rounded text-electric-600">
                <span class="text-xs font-bold text-slate-700">Published (Visible to public)</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" {{ $guide->is_featured ? 'checked' : '' }} class="w-4 h-4 rounded text-flare-600">
                <span class="text-xs font-bold text-slate-700">Featured</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <a href="{{ route('admin.guides.index') }}" class="px-4 py-2.5 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md">
                <i data-lucide="check" class="w-4 h-4"></i>
                <span>Save Changes</span>
            </button>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toolbarOptions = [
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            [{ 'font': [] }],
            [{ 'size': ['small', false, 'large', 'huge'] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'align': [] }],
            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
            [{ 'indent': '-1' }, { 'indent': '+1' }],
            ['blockquote', 'code-block'],
            ['link', 'image'],
            ['clean']
        ];

        const quill = new Quill('#quillEditor', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Compose technical electrical article with custom titles, typography, alignment, and diagrams...'
        });

        // Populate existing content (convert plain linebreaks to html paragraphs if needed)
        let initialContent = document.getElementById('hiddenContent').value;
        if (initialContent) {
            if (!initialContent.includes('<p>') && !initialContent.includes('<h')) {
                initialContent = initialContent.split('\n\n').map(p => `<p>${p.replace(/\n/g, '<br>')}</p>`).join('');
            }
            quill.root.innerHTML = initialContent;
        }

        // Live Word & Character Counter
        function updateCounts() {
            const text = quill.getText().trim();
            const words = text ? text.split(/\s+/).length : 0;
            const chars = text.length;

            document.getElementById('wordCount').textContent = words + ' words';
            document.getElementById('charCount').textContent = chars + ' chars';
        }

        quill.on('text-change', updateCounts);
        updateCounts();

        // Sync to hidden textarea on form submit
        document.getElementById('guideEditForm').addEventListener('submit', function (e) {
            const html = quill.root.innerHTML;
            if (quill.getText().trim().length === 0) {
                alert('Please write article content before submitting.');
                e.preventDefault();
                return false;
            }
            document.getElementById('hiddenContent').value = html;
        });
    });
</script>
@endpush
