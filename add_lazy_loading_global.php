<?php

function processDirectory($dir) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $path = "$dir/$file";
        if (is_dir($path)) {
            processDirectory($path);
        } elseif (str_ends_with($file, '.php')) {
            // Skip the hero banner to ensure fast LCP
            if ($file === 'hero_banner.blade.php') continue;
            
            $content = file_get_contents($path);
            $newContent = preg_replace('/<img(?![^>]*loading=["\']lazy["\'])\s+src=/i', '<img loading="lazy" src=', $content);
            if ($newContent !== $content) {
                file_put_contents($path, $newContent);
            }
        }
    }
}

processDirectory('resources/views');
