<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo App\Models\Post::count() . " posts total.\n";
echo App\Models\Post::published()->count() . " posts published.\n";
print_r(App\Models\Post::all()->toArray());
