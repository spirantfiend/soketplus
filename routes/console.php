<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

// Schedule-ready backups (configurable via settings in future, defaults here)
Schedule::command('app:backup database')->dailyAt('01:00');
Schedule::command('app:backup files')->weeklyOn(0, '02:00'); // Sunday at 2 AM
Schedule::command('app:backup full')->monthlyOn(1, '03:00'); // 1st of every month at 3 AM
