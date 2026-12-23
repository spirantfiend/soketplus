<?php
$c = file_get_contents('routes/web.php');
$c = str_replace(
    "Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.index');",
    "Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.index');\n        Route::get('/dashboard/charts', [App\Http\Controllers\Admin\DashboardChartController::class, 'getChartData'])->name('dashboard.charts');",
    $c
);
file_put_contents('routes/web.php', $c);
