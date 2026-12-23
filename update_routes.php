<?php
$file = 'routes/web.php';
$lines = file($file);
$insertIndex = 205;
$routes = "
        // Backups (Super Admin only for safety)
        Route::middleware('admin.role:admin')->group(function () {
            Route::get('/backups', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backups.index');
            Route::post('/backups', [\App\Http\Controllers\Admin\BackupController::class, 'create'])->name('backups.create');
            Route::get('/backups/{file}/download', [\App\Http\Controllers\Admin\BackupController::class, 'download'])->name('backups.download');
            Route::delete('/backups/{file}', [\App\Http\Controllers\Admin\BackupController::class, 'destroy'])->name('backups.destroy');
        });\n";
array_splice($lines, $insertIndex, 0, $routes);
file_put_contents($file, implode('', $lines));
