<?php

namespace App\Console\Commands;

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
                $this->error('Falha ao gerar backup SQLite.');

                return self::FAILURE;
            }

            $this->info('Backup salvo em: '.$path);
            $this->line('Método: php (sqlite)');

            return self::SUCCESS;
        }

        $result = DatabaseBackup::create($config, $path);

        if (! $result['ok']) {
            $this->error('Falha ao gerar backup. Instale mysqldump, use Docker (MySQL no compose) ou verifique a conexão do banco.');
            $this->line('Dica Windows: defina IMOBPLUS_MYSQLDUMP_PATH no .env ou suba o MySQL com docker compose up -d mysql');

            return self::FAILURE;
        }

        $this->info('Backup salvo em: '.$path);
        $this->line('Método: '.$result['method']);

        return self::SUCCESS;
    }
}
