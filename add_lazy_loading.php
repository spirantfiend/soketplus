<?php
$dir = 'resources/views/partials/home';
$files = scandir($dir);
foreach($files as $file) {
    if (str_ends_with($file, '.php') && $file !== 'hero_banner.blade.php') {
        $content = file_get_contents("$dir/$file");
        // Replace <img src= with <img loading="lazy" src= if not already there
        $content = preg_replace('/<img(?![^>]*loading=["\']lazy["\'])\s+src=/i', '<img loading="lazy" src=', $content);
        file_put_contents("$dir/$file", $content);
    }
}
