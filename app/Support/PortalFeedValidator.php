<?php

namespace App\Support;

use App\Models\Imovel;
use Illuminate\Support\Collection;

class PortalFeedValidator
{
    /**
     * @param  Collection<int, Imovel>  $imoveis
     * @return list<array{imovel_id: int, titulo: string, erros: list<string>}>
     */
    public static function validate(Collection $imoveis): array
    {
        $issues = [];

        foreach ($imoveis as $imovel) {
            $erros = [];

            if (! $imovel->titulo) {
                $erros[] = 'Título obrigatório';
            }

            if ((float) $imovel->valor <= 0) {
                $erros[] = 'Preço inválido';
            }

            if (! $imovel->cidade) {
                $erros[] = 'Cidade obrigatória';
            }

            if ($imovel->fotos->isEmpty()) {
                $erros[] = 'Pelo menos uma foto';
            }

            if ($erros !== []) {
                $issues[] = [
                    'imovel_id' => $imovel->id,
                    'titulo' => $imovel->titulo,
                    'erros' => $erros,
                ];
            }
        }

        return $issues;
    }
}
