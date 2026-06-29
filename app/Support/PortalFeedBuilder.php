<?php

namespace App\Support;

use App\Enums\FinalidadeImovel;
use App\Enums\TipoImovel;
use App\Models\Imobiliaria;
use App\Models\Imovel;
use Illuminate\Support\Collection;

class PortalFeedBuilder
{
    /**
     * @return Collection<int, Imovel>
     */
    public static function published(Imobiliaria $imobiliaria): Collection
    {
        return Imovel::query()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->whereNotNull('publicado_em')
            ->with(['fotos'])
            ->orderByDesc('publicado_em')
            ->limit(5000)
            ->get();
    }

    public static function tipoPortal(TipoImovel $tipo): string
    {
        return match ($tipo) {
            TipoImovel::Apartamento, TipoImovel::Cobertura => 'Apartamento',
            TipoImovel::Casa => 'Casa',
            TipoImovel::Terreno => 'Terreno',
            TipoImovel::Comercial => 'Comercial',
            TipoImovel::Rural => 'Rural',
        };
    }

    public static function finalidadePortal(FinalidadeImovel $finalidade): string
    {
        return match ($finalidade) {
            FinalidadeImovel::Venda => 'Venda',
            FinalidadeImovel::Aluguel => 'Aluguel',
        };
    }
}
