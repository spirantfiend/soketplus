<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function index()
    {
        // System telemetry
        $diagnostics = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug') ? 'Enabled (Development)' : 'Disabled (Production Safe)',
            'db_connection' => config('database.default'),
            'server_os' => PHP_OS,
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time') . 's',
            'server_time' => now()->format('Y-m-d H:i:s T'),
            'disk_free_gb' => round(disk_free_space(base_path()) / (1024 * 1024 * 1024), 2),
        ];

        // Database health check
        try {
            DB::connection()->getPdo();
            $dbConnected = true;
            $dbName = DB::connection()->getDatabaseName();
        } catch (\Exception $e) {
            $dbConnected = false;
            $dbName = 'Unavailable';
        }

        $diagnostics['db_connected'] = $dbConnected;
        $diagnostics['db_name'] = $dbName;

        return view('admin.system.index', compact('diagnostics'));
    }

    public function runAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:clear_views,clear_cache,clear_routes,clear_config,storage_link,optimize_clear',
        ]);

        $action = $request->action;
        $output = '';

        switch ($action) {
            case 'clear_views':
                Artisan::call('view:clear');
                $output = Artisan::output();
                $msg = 'Compiled Blade templates cleared successfully.';
                break;

            case 'clear_cache':
                Artisan::call('cache:clear');
                $output = Artisan::output();
                $msg = 'Application data cache flushed successfully.';
                break;

            case 'clear_routes':
                Artisan::call('route:clear');
                $output = Artisan::output();
                $msg = 'Route cache cleared successfully.';
                break;

            case 'clear_config':
                Artisan::call('config:clear');
                $output = Artisan::output();
                $msg = 'Configuration cache cleared successfully.';
                break;

            case 'storage_link':
                Artisan::call('storage:link');
                $output = Artisan::output();
                $msg = 'Public storage symlink verified & re-linked.';
                break;

            case 'optimize_clear':
                Artisan::call('optimize:clear');
                $output = Artisan::output();
                $msg = 'Full system optimization cache cleared.';
                break;
        }

        return back()->with('success', "{$msg} Output: " . trim($output));
    }
}
