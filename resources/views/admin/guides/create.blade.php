@extends('layouts.admin')

@section('page_title', 'Create Electrical Guide / Article')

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
        min-height: 380px;
        font-family: inherit;
        font-size: 0.925rem;
        background-color: #ffffff;
    }
    .ql-editor {
        min-height: 380px;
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
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Create Technical Article</h2>
            <p class="text-xs text-slate-500">Draft an installation manual, sizing guide, or safety bulletin with full word-processing tools.</p>
        </div>
        <a href="{{ route('admin.guides.index') }}" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">
            &larr; Back to Articles
        </a>
    </div>

    <form id="guideForm" action="{{ route('admin.guides.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Article Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. 2-Way Piano Switch Wiring & Staircase Circuit Diagram" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-electric-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                <select name="category" required class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
                    <option value="Installation Guide">Installation Guide</option>
                    <option value="Sizing & Calculations">Sizing & Calculations</option>
                    <option value="Safety & Compliance">Safety & Compliance</option>
                    <option value="Switchgear">Switchgear</option>
                    <option value="LED Lighting">LED Lighting</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Estimated Reading Time (Minutes) *</label>
                <input type="number" name="reading_time_minutes" id="reading_time_input" value="{{ old('reading_time_minutes', 5) }}" required min="1" max="60" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Summary / SEO Excerpt (1-2 sentences) *</label>
            <textarea name="summary" rows="2" required placeholder="Concise overview explaining what this guide teaches..." class="w-full text-xs p-3 border border-slate-200 rounded-xl">{{ old('summary') }}</textarea>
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
            <textarea name="content" id="hiddenContent" class="hidden">{{ old('content') }}</textarea>
            <p class="text-[10px] text-slate-400 mt-1">Use toolbar above to format titles, adjust font sizes, apply alignment, add numbered/bullet lists, colors, blockquotes, and links.</p>
        </div>

        <div class="flex items-center gap-6 pt-2">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_published" value="1" checked class="w-4 h-4 rounded text-electric-600">
                <span class="text-xs font-bold text-slate-700">Publish Immediately</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded text-flare-600">
                <span class="text-xs font-bold text-slate-700">Feature on Homepage</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <a href="{{ route('admin.guides.index') }}" class="px-4 py-2.5 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md">
                <i data-lucide="check" class="w-4 h-4"></i>
                <span>Publish Guide</span>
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

        // Populate initial content if old() exists
        const initialContent = document.getElementById('hiddenContent').value;
        if (initialContent) {
            quill.root.innerHTML = initialContent;
        }

        // Live Word & Character Counter
        function updateCounts() {
            const text = quill.getText().trim();
            const words = text ? text.split(/\s+/).length : 0;
            const chars = text.length;

            document.getElementById('wordCount').textContent = words + ' words';
            document.getElementById('charCount').textContent = chars + ' chars';

            // Auto estimate reading time (approx 200 words per minute)
            const readingMin = Math.max(1, Math.ceil(words / 200));
            const readingInput = document.getElementById('reading_time_input');
            if (readingInput && !readingInput.dataset.manual) {
                readingInput.value = readingMin;
            }
        }

        quill.on('text-change', updateCounts);
        updateCounts();

        document.getElementById('reading_time_input').addEventListener('input', function() {
            this.dataset.manual = "true";
        });

        // Sync to hidden textarea on form submit
        document.getElementById('guideForm').addEventListener('submit', function (e) {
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
