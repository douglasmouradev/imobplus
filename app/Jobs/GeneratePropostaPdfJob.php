<?php

namespace App\Jobs;

use App\Actions\Documents\RenderPdf;
use App\Models\Imobiliaria;
use App\Models\Proposta;
use App\Services\TenantContext;
use App\Support\MediaStorage;
use App\Support\ProcessingStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class GeneratePropostaPdfJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $propostaId,
        public int $imobiliariaId,
    ) {}

    public function handle(RenderPdf $pdf): void
    {
        $imobiliaria = Imobiliaria::query()->find($this->imobiliariaId);

        if (! $imobiliaria) {
            return;
        }

        TenantContext::set($imobiliaria);

        $proposta = Proposta::query()->with(['imovel', 'lead'])->find($this->propostaId);

        if (! $proposta) {
            return;
        }

        $path = MediaStorage::tenantPath($this->imobiliariaId, 'documentos/propostas/proposta-'.$proposta->id.'.pdf');

        $view = config('imobplus.pdf_views.proposta', 'pdf.proposta');

        $pdf->storeFromView(
            view($view, compact('proposta', 'imobiliaria')),
            $path,
        );

        $proposta->update(['pdf_path' => $path]);

        ProcessingStatus::clearPdf('proposta', $proposta->id);

        Log::info('pdf.proposta.generated', [
            'imobiliaria_id' => $this->imobiliariaId,
            'proposta_id' => $proposta->id,
        ]);

        TenantContext::clear();
    }
}
