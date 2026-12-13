<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupDatabaseCommand extends Command
{
    protected $signature = 'db:backup {--keep=30 : Jumlah hari cadangan yang disimpan}';
    protected $description = 'Cadangkan basis data ke storage/app/backups secara otomatis';

    public function handle(): int
    {
        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $timestamp = now()->format('Y-m-d_His');

        if ($connection === 'sqlite') {
            $dbPath = $config['database'] ?? database_path('database.sqlite');
            if (!File::exists($dbPath)) {
                $this->error("File SQLite tidak ditemukan: {$dbPath}");
                return self::FAILURE;
            }
            $target = "{$backupDir}/backup_{$timestamp}.sqlite";
            File::copy($dbPath, $target);
            $this->info("Backup SQLite berhasil: {$target}");
        } elseif (in_array($connection, ['mysql', 'mariadb'], true)) {
            $target = "{$backupDir}/backup_{$timestamp}.sql";
            $host = escapeshellarg((string) ($config['host'] ?? '127.0.0.1'));
            $port = escapeshellarg((string) ($config['port'] ?? '3306'));
            $user = escapeshellarg((string) ($config['username'] ?? 'root'));
            $db = escapeshellarg((string) ($config['database'] ?? ''));
            $pass = (string) ($config['password'] ?? '');

            $envPrefix = $pass !== '' ? 'MYSQL_PWD=' . escapeshellarg($pass) . ' ' : '';
            $cmd = "{$envPrefix}mysqldump -h {$host} -P {$port} -u {$user} {$db} > " . escapeshellarg($target);
            exec($cmd, $output, $code);

            if ($code !== 0) {
                $this->error('mysqldump gagal dijalankan.');
                return self::FAILURE;
            }
            $this->info("Backup {$connection} berhasil: {$target}");
        } else {
            $this->error("Koneksi {$connection} belum didukung untuk backup otomatis.");
            return self::FAILURE;
        }

        // Hapus cadangan lebih lama dari --keep hari
        $keepDays = max(1, (int) $this->option('keep'));
        $cutoff = now()->subDays($keepDays)->getTimestamp();
        foreach (File::files($backupDir) as $file) {
            if ($file->getMTime() < $cutoff) {
                File::delete($file->getPathname());
            }
        }

        return self::SUCCESS;
    }
}
