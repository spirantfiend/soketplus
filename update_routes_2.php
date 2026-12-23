<?php
$file = 'routes/web.php';
$content = file_get_contents($file);
$content = str_replace(
    "Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');",
    "Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');\nRoute::get('/categories', [ShopController::class, 'categories'])->name('categories.index');",
    $content
);
file_put_contents($file, $content);
echo "Done";
