<?php

namespace App\Jobs;

use App\Actions\Documents\RenderPdf;
use App\Models\Contrato;
use App\Models\Imobiliaria;
use App\Services\TenantContext;
use App\Support\MediaStorage;
use App\Support\ProcessingStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class GenerateContratoPdfJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $contratoId,
        public int $imobiliariaId,
    ) {}

    public function handle(RenderPdf $pdf): void
    {
        $imobiliaria = Imobiliaria::query()->find($this->imobiliariaId);

        if (! $imobiliaria) {
            return;
        }

        TenantContext::set($imobiliaria);

        $contrato = Contrato::query()->with('proposta.imovel')->find($this->contratoId);

        if (! $contrato) {
            return;
        }

        $path = MediaStorage::tenantPath($this->imobiliariaId, 'documentos/contratos/contrato-'.$contrato->id.'.pdf');

        $view = config('imobplus.pdf_views.contrato', 'pdf.contrato');

        $pdf->storeFromView(
            view($view, compact('contrato', 'imobiliaria')),
            $path,
        );

        $contrato->update(['pdf_path' => $path]);

        ProcessingStatus::clearPdf('contrato', $contrato->id);

        Log::info('pdf.contrato.generated', [
            'imobiliaria_id' => $this->imobiliariaId,
            'contrato_id' => $contrato->id,
        ]);

        TenantContext::clear();
    }
}
