<?php

namespace App\Console\Commands;

use App\Support\BackupStorage;
use Illuminate\Console\Command;

class PruneBackups extends Command
{
    protected $signature = 'imob:prune-backups {--days= : Dias para manter localmente}';

    protected $description = 'Remove backups locais antigos';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: config('imobplus.backup_keep_days', 7));
        $removed = BackupStorage::pruneLocal($days);

        $this->info("Backups removidos: {$removed} (mantidos {$days} dias)");

        return self::SUCCESS;
    }
}
