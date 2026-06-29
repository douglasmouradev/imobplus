<?php

namespace App\Services\Portals;

use App\Models\Imovel;
use App\Models\ImovelPortalSync;
use Illuminate\Support\Str;

abstract class AbstractPortalDriver implements PortalDriver
{
    public function sync(Imovel $imovel): ImovelPortalSync
    {
        $sync = ImovelPortalSync::query()->firstOrNew([
            'imovel_id' => $imovel->id,
            'portal' => $this->portal(),
        ]);

        $sync->imobiliaria_id = $imovel->imobiliaria_id;
        $sync->status = 'pending';
        $sync->error_message = null;
        $sync->save();

        try {
            $this->assertPublishable($imovel);
            $externalId = $this->pushToPortal($imovel);

            $sync->update([
                'status' => 'synced',
                'external_id' => $externalId,
                'synced_at' => now(),
                'error_message' => null,
            ]);
        } catch (\Throwable $e) {
            $sync->update([
                'status' => 'error',
                'error_message' => Str::limit($e->getMessage(), 500),
            ]);
        }

        return $sync->fresh();
    }

    protected function assertPublishable(Imovel $imovel): void
    {
        if (! $imovel->publicado_em) {
            throw new \RuntimeException('Imóvel não está publicado no site.');
        }

        if (! $imovel->valor || ! $imovel->cidade) {
            throw new \RuntimeException('Imóvel incompleto para sincronização (valor/cidade).');
        }
    }

    abstract protected function pushToPortal(Imovel $imovel): string;
}
