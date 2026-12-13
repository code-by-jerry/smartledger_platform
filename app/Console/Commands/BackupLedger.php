<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class BackupLedger extends Command
{
    protected $signature = 'ledger:backup {--verify : Verify the backup checksum and readability after creation}';

    protected $description = 'Create a timestamped JSON backup of all SmartLedger tables';

    protected array $tables = [
        'users',
        'businesses',
        'parties',
        'products',
        'transactions',
        'stock_movements',
        'expenses',
        'import_logs',
    ];

    public function handle(): int
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);

        $data = [];
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table)) {
                $data[$table] = DB::table($table)->get()->map(fn ($row) => (array) $row)->all();
            }
        }

        $payload = [
            'generated_at' => now()->toIso8601String(),
            'timezone' => config('app.timezone'),
            'tables' => $data,
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $checksum = hash('sha256', $json);

        $filename = 'ledger-backup-' . now()->format('Y-m-d_His') . '.json';
        $path = $dir . DIRECTORY_SEPARATOR . $filename;
        File::put($path, $json);
        File::put($path . '.sha256', $checksum);

        $this->info("Backup created: {$path}");

        if ($this->option('verify')) {
            $read = File::get($path);
            $decoded = json_decode($read, true);
            $actualChecksum = hash('sha256', $read);

            if (! is_array($decoded) || ! isset($decoded['tables']) || $actualChecksum !== $checksum) {
                $this->error('Backup verification failed!');

                return self::FAILURE;
            }

            $this->info('Backup verified successfully (checksum OK).');
        }

        return self::SUCCESS;
    }
}
