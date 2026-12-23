<div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-6">
    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
        <i data-lucide="search" class="w-4 h-4 text-electric-600"></i> SEO & Social Sharing
    </h3>
    
    <div class="space-y-4">
        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-900">Meta Title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $model->meta_title ?? '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
            <p class="text-xs text-slate-500">Leave blank to use the primary title.</p>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-900">Meta Description</label>
            <textarea name="meta_description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">{{ old('meta_description', $model->meta_description ?? '') }}</textarea>
            <p class="text-xs text-slate-500">A brief description for search engines.</p>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-900">Canonical URL</label>
            <input type="url" name="canonical_url" value="{{ old('canonical_url', $model->canonical_url ?? '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
            <p class="text-xs text-slate-500">Leave blank to default to the current URL.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">OG Title</label>
                <input type="text" name="og_title" value="{{ old('og_title', $model->og_title ?? '') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                <p class="text-xs text-slate-500">For Facebook/LinkedIn/Twitter sharing.</p>
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-900">OG Image</label>
                @if(isset($model) && $model->og_image)
                    <div class="mb-2">
                        <img loading="lazy" src="{{ asset($model->og_image) }}" class="h-12 rounded border border-slate-200">
                    </div>
                @endif
                <input type="file" name="og_image" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-electric-50 file:text-electric-700 hover:file:bg-electric-100">
                <p class="text-xs text-slate-500">Ideal size: 1200x630px.</p>
            </div>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-900">OG Description</label>
            <textarea name="og_description" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">{{ old('og_description', $model->og_description ?? '') }}</textarea>
        </div>

        <div class="space-y-2 pt-4 border-t border-slate-100">
            <label class="block text-sm font-bold text-slate-900">Robots</label>
            <select name="robots" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                <option value="index, follow" {{ old('robots', $model->robots ?? '') == 'index, follow' ? 'selected' : '' }}>Index, Follow</option>
                <option value="noindex, follow" {{ old('robots', $model->robots ?? '') == 'noindex, follow' ? 'selected' : '' }}>No Index, Follow</option>
                <option value="index, nofollow" {{ old('robots', $model->robots ?? '') == 'index, nofollow' ? 'selected' : '' }}>Index, No Follow</option>
                <option value="noindex, nofollow" {{ old('robots', $model->robots ?? '') == 'noindex, nofollow' ? 'selected' : '' }}>No Index, No Follow</option>
            </select>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-900">Custom JSON-LD Schema Script</label>
            <textarea name="schema_script" rows="4" placeholder="{&#34;@context&#34;: &#34;https://schema.org&#34;,...}" class="w-full bg-slate-900 text-slate-200 font-mono border border-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-electric-500">{{ old('schema_script', $model->schema_script ?? '') }}</textarea>
            <p class="text-xs text-slate-500">The system automatically generates basic schema. Paste custom JSON-LD here to override or append.</p>
        </div>
    </div>
</div>
