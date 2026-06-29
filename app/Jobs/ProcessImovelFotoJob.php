<?php

namespace App\Jobs;

use App\Actions\Imoveis\ProcessImovelFoto;
use App\Models\Imobiliaria;
use App\Models\ImovelFoto;
use App\Services\TenantContext;
use App\Support\MediaStorage;
use App\Support\ProcessingStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessImovelFotoJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $fotoId,
        public int $imobiliariaId,
        public string $tempPath,
    ) {}

    public function handle(ProcessImovelFoto $processor): void
    {
        $imobiliaria = Imobiliaria::query()->find($this->imobiliariaId);

        if (! $imobiliaria) {
            return;
        }

        TenantContext::set($imobiliaria);

        $foto = ImovelFoto::query()->find($this->fotoId);

        if (! $foto || ! MediaStorage::disk()->exists($this->tempPath)) {
            TenantContext::clear();

            return;
        }

        $absolute = MediaStorage::disk()->path($this->tempPath);
        $processed = $processor->executeFromPath($absolute, $foto->imovel_id, $this->imobiliariaId);

        if ($foto->caminho && $foto->caminho !== $this->tempPath) {
            MediaStorage::disk()->delete($foto->caminho);
        }

        MediaStorage::disk()->delete($this->tempPath);

        $foto->update([
            'caminho' => $processed['path'],
            'thumb_caminho' => $processed['thumb_path'],
        ]);

        ProcessingStatus::clearFoto($foto->id);

        Log::info('imovel.foto.processed', [
            'imobiliaria_id' => $this->imobiliariaId,
            'foto_id' => $foto->id,
        ]);

        TenantContext::clear();
    }
}
