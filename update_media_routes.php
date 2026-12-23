<?php
$c = file_get_contents('routes/web.php');
$c = str_replace(
    "Route::delete('/media', [AdminMediaController::class, 'destroy'])->name('media.destroy');",
    "Route::delete('/media', [AdminMediaController::class, 'destroy'])->name('media.destroy');\n            Route::post('/media/rename', [AdminMediaController::class, 'rename'])->name('media.rename');\n            Route::post('/media/metadata', [AdminMediaController::class, 'updateMetadata'])->name('media.metadata');",
    $c
);
file_put_contents('routes/web.php', $c);
