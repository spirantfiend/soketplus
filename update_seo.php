<?php

$seoRules = <<<PHP
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'canonical_url' => 'nullable|url|max:255',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|image|max:2048',
            'robots' => 'nullable|string|max:255',
            'schema_script' => 'nullable|string',
PHP;

$ogImageLogicStore = <<<PHP
        if (\$request->hasFile('og_image')) {
            \$validated['og_image'] = '/storage/' . \$request->file('og_image')->store('seo', 'public');
        }
PHP;

$ogImageLogicUpdate = <<<PHP
        if (\$request->hasFile('og_image')) {
            if (\$model->og_image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('/storage/', '', \$model->og_image));
            }
            \$validated['og_image'] = '/storage/' . \$request->file('og_image')->store('seo', 'public');
        }
PHP;

echo "Done writing strings\n";
