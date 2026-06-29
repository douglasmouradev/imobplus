<?php

namespace App\Console\Commands;

use App\Models\AiAssistantMessage;
use App\Models\AiUsageLog;
use Illuminate\Console\Command;

class PruneAiLogsCommand extends Command
{
    protected $signature = 'imob:prune-ai-logs';

    protected $description = 'Remove logs antigos da IA conforme política de retenção';

    public function handle(): int
    {
        $days = (int) config('imobplus.ai.retention_days', 90);
        $cutoff = now()->subDays($days);

        $messages = AiAssistantMessage::query()->where('created_at', '<', $cutoff)->delete();
        $usage = AiUsageLog::query()->where('created_at', '<', $cutoff)->delete();

        $this->info("Removidos {$messages} mensagens e {$usage} registros de uso.");

        return self::SUCCESS;
    }
}
