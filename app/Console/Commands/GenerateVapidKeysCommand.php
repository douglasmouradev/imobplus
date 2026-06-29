<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

class GenerateVapidKeysCommand extends Command
{
    protected $signature = 'imob:generate-vapid-keys';

    protected $description = 'Gera chaves VAPID para notificações push do painel';

    public function handle(): int
    {
        $keys = VAPID::createVapidKeys();

        $this->line('Adicione ao .env:');
        $this->newLine();
        $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
        $this->line('VAPID_SUBJECT=mailto:admin@seudominio.com');

        return self::SUCCESS;
    }
}
