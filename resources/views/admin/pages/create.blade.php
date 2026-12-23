@extends('layouts.admin')

@section('page_title', 'Create CMS Static Page')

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
</style>
@endpush

@section('content')
<div class="max-w-4xl space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Create CMS Page</h2>
            <p class="text-xs text-slate-500">Draft a company profile, corporate terms, or warranty policy with full word customization tools.</p>
        </div>
        <a href="{{ route('admin.pages.index') }}" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">
            &larr; Back to Pages
        </a>
    </div>

    <form id="pageForm" action="{{ route('admin.pages.store') }}" method="POST" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Page Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Factory Warranty & Replacement Terms" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-electric-500">
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="block text-xs font-bold text-slate-700">Page Content & Formatting *</label>
                <div class="flex items-center gap-3 text-[11px] text-slate-400 font-mono">
                    <span id="pageWordCount">0 words</span>
                </div>
            </div>

            <div id="quillPageEditor"></div>
            <textarea name="content" id="hiddenPageContent" class="hidden">{{ old('content') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">SEO Meta Title (Optional)</label>
                <input type="text" name="meta_title" value="{{ old('meta_title') }}" placeholder="Custom browser title" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">SEO Meta Description (Optional)</label>
                <input type="text" name="meta_description" value="{{ old('meta_description') }}" placeholder="Search engine snippet (max 160 chars)" class="w-full text-xs px-3.5 py-2.5 border border-slate-200 rounded-xl">
            </div>
        </div>

        <div class="pt-2">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_published" value="1" checked class="w-4 h-4 rounded text-electric-600">
                <span class="text-xs font-bold text-slate-700">Published (Visible to public)</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <a href="{{ route('admin.pages.index') }}" class="px-4 py-2.5 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-electric-600 hover:bg-electric-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md">
                <i data-lucide="check" class="w-4 h-4"></i>
                <span>Publish Page</span>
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

        const quill = new Quill('#quillPageEditor', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
            placeholder: 'Draft static CMS page content with custom headers, typography, and lists...'
        });

        const initialContent = document.getElementById('hiddenPageContent').value;
        if (initialContent) {
            quill.root.innerHTML = initialContent;
        }

        quill.on('text-change', function () {
            const words = quill.getText().trim() ? quill.getText().trim().split(/\s+/).length : 0;
            document.getElementById('pageWordCount').textContent = words + ' words';
        });

        document.getElementById('pageForm').addEventListener('submit', function (e) {
            if (quill.getText().trim().length === 0) {
                alert('Please enter page content before publishing.');
                e.preventDefault();
                return false;
            }
            document.getElementById('hiddenPageContent').value = quill.root.innerHTML;
        });
    });
</script>
@endpush
