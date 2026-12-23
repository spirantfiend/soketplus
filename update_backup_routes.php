<?php

$content = file_get_contents('routes/web.php');

$search = "        // Notifications\n        Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');\n        Route::post('/notifications/mark-all-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');\n        Route::post('/notifications/{id}/read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');";

$replace = $search . "\n\n        // Backups (Super Admin only for safety)\n        Route::middleware('admin.role:admin')->group(function () {\n            Route::get('/backups', [App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backups.index');\n            Route::post('/backups', [App\Http\Controllers\Admin\BackupController::class, 'create'])->name('backups.create');\n            Route::get('/backups/{file}/download', [App\Http\Controllers\Admin\BackupController::class, 'download'])->name('backups.download');\n            Route::delete('/backups/{file}', [App\Http\Controllers\Admin\BackupController::class, 'destroy'])->name('backups.destroy');\n        });";

$content = str_replace($search, $replace, $content);
file_put_contents('routes/web.php', $content);
