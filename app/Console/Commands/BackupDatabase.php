<?php

namespace App\Console\Commands;

use App\Support\BackupStorage;
use App\Support\DatabaseBackup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'imob:backup {--path= : Diretório de destino}';

    protected $description = 'Gera backup SQL do banco de dados';

    public function handle(): int
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $driver = $config['driver'] ?? '';

        if (! in_array($driver, ['mysql', 'sqlite'], true)) {
            $this->error('Backup automático suportado para MySQL e SQLite.');

            return self::FAILURE;
        }

        $dir = $this->option('path') ?: storage_path('app/backups');
        File::ensureDirectoryExists($dir);

        $filename = sprintf('imobplus-%s.sql', now()->format('Y-m-d-His'));
        $path = $dir.DIRECTORY_SEPARATOR.$filename;

        if ($driver === 'sqlite') {
            if (! DatabaseBackup::viaPhp($config, $path)) {
                BackupStorage::logFailure($filename, 'Falha no export PHP (sqlite)');

                return self::FAILURE;
            }

            $this->finalize($filename, 'php', $path);

            return self::SUCCESS;
        }

        $result = DatabaseBackup::create($config, $path);

        if (! $result['ok']) {
            BackupStorage::logFailure($filename, 'Nenhum método de backup disponível');

            $this->error('Falha ao gerar backup. Instale mysqldump, use Docker ou verifique a conexão.');
            $this->line('Dica: IMOBPLUS_MYSQLDUMP_PATH ou docker compose up -d mysql');

            return self::FAILURE;
        }

        $this->finalize($filename, $result['method'], $path);

        return self::SUCCESS;
    }

    private function finalize(string $filename, string $method, string $path): void
    {
        $remote = BackupStorage::uploadToRemote($path, $filename);
        BackupStorage::logSuccess($filename, $method, $path, $remote);
        BackupStorage::pruneLocal((int) config('imobplus.backup_keep_days', 7));

        $this->info('Backup salvo em: '.$path);
        $this->line('Método: '.$method);

        if ($remote) {
            $this->line('Remoto: '.$remote);
        }
    }
}
