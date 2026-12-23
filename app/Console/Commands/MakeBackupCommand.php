<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class MakeBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:backup {type=full : The type of backup (database, files, full)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a backup of the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type');
        $backupDir = storage_path('app/backups');

        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true, true);
        }

        $timestamp = date('Y-m-d_H-i-s');
        $success = false;

        $this->info("Starting {$type} backup...");

        try {
            if ($type === 'database' || $type === 'full') {
                $dbFile = $backupDir . "/db_backup_{$timestamp}.sql";
                $this->backupDatabase($dbFile);
                $this->info("Database backup created at: {$dbFile}");
                $success = true;
            }

            if ($type === 'files' || $type === 'full') {
                $filesFile = $backupDir . "/files_backup_{$timestamp}.zip";
                $this->backupFiles($filesFile);
                $this->info("Files backup created at: {$filesFile}");
                $success = true;
            }

            if ($success) {
                \App\Models\ActivityLog::logAdmin('System Backup', "Created {$type} backup successfully");
                $this->info('Backup completed successfully.');
            }
        } catch (\Exception $e) {
            $this->error("Backup failed: " . $e->getMessage());
            Log::error("Backup failed: " . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    private function backupDatabase($path)
    {
        $db = config('database.connections.mysql.database');
        $user = config('database.connections.mysql.username');
        $pass = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');

        $passArg = $pass ? "-p\"{$pass}\"" : "";
        $command = "mysqldump -h {$host} -P {$port} -u {$user} {$passArg} {$db} > \"{$path}\"";
        
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception("Database dump failed. Make sure mysqldump is accessible.");
        }
    }

    private function backupFiles($path)
    {
        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            $dirsToZip = [
                public_path('images'),
                storage_path('app/public'),
            ];

            foreach ($dirsToZip as $dir) {
                if (File::exists($dir)) {
                    $files = new \RecursiveIteratorIterator(
                        new \RecursiveDirectoryIterator($dir),
                        \RecursiveIteratorIterator::LEAVES_ONLY
                    );

                    foreach ($files as $name => $file) {
                        if (!$file->isDir()) {
                            $filePath = $file->getRealPath();
                            $relativePath = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $filePath);
                            $zip->addFile($filePath, $relativePath);
                        }
                    }
                }
            }
            $zip->close();
        } else {
            throw new \Exception("Failed to create zip file for files backup.");
        }
    }
}
