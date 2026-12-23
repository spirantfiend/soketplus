<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    public function index()
    {
        $backupDir = storage_path('app/backups');
        
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true, true);
        }

        $files = collect(File::files($backupDir))
            ->sortByDesc(fn($file) => $file->getMTime())
            ->map(function ($file) {
                return [
                    'name' => $file->getFilename(),
                    'size' => round($file->getSize() / 1024 / 1024, 2), // MB
                    'date' => date('M d, Y H:i:s', $file->getMTime()),
                ];
            });

        return view('admin.settings.backups', compact('files'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'type' => 'required|in:database,files,full'
        ]);

        try {
            Artisan::call('app:backup', ['type' => $request->type]);
            return back()->with('success', ucfirst($request->type) . ' backup created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function download($file)
    {
        $path = storage_path('app/backups/' . $file);
        
        if (!File::exists($path)) {
            return back()->with('error', 'Backup file not found.');
        }

        \App\Models\ActivityLog::logAdmin('Backup Downloaded', "Downloaded backup: {$file}");
        
        return response()->download($path);
    }

    public function destroy($file)
    {
        $path = storage_path('app/backups/' . $file);
        
        if (File::exists($path)) {
            File::delete($path);
            \App\Models\ActivityLog::logAdmin('Backup Deleted', "Deleted backup: {$file}");
            return back()->with('success', 'Backup deleted successfully.');
        }

        return back()->with('error', 'Backup file not found.');
    }
}
