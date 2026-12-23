<?php
function processDir($dir) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $path = "$dir/$file";
        if (is_dir($path)) processDir($path);
        elseif (str_ends_with($file, '.php')) {
            $content = file_get_contents($path);
            $newContent = str_replace("with('children')", "with('childrenRecursive')", $content);
            $newContent = str_replace("with(['children'", "with(['childrenRecursive'", $newContent);
            $newContent = str_replace("with(['children',", "with(['childrenRecursive',", $newContent);
            if ($newContent !== $content) {
                file_put_contents($path, $newContent);
                echo "Updated $path\n";
            }
        }
    }
}
processDir('app/Http/Controllers');
