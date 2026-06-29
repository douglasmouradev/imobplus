<?php

namespace App\Services\Search;

use App\Models\Imovel;
use App\Models\User;
use App\Support\CorretorVisibility;
use Illuminate\Database\Eloquent\Builder;

class ImovelSearchService
{
    /**
     * @param  array<string, mixed>  $filtros
     */
    public function query(User $user, array $filtros = []): Builder
    {
        $query = CorretorVisibility::scope(Imovel::query(), $user);

        if (! empty($filtros['q'])) {
            $term = '%'.trim((string) $filtros['q']).'%';
            $query->where(function (Builder $q) use ($term) {
                $q->where('titulo', 'like', $term)
                    ->orWhere('descricao', 'like', $term)
                    ->orWhere('cidade', 'like', $term)
                    ->orWhere('bairro', 'like', $term)
                    ->orWhere('slug', 'like', $term);
            });
        }

        if (! empty($filtros['finalidade'])) {
            $query->where('finalidade', $filtros['finalidade']);
        }

        if (! empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        if (! empty($filtros['status'])) {
            $query->where('status', $filtros['status']);
        }

        if (isset($filtros['valor_min']) && $filtros['valor_min'] !== '') {
            $query->where('valor', '>=', $filtros['valor_min']);
        }

        if (isset($filtros['valor_max']) && $filtros['valor_max'] !== '') {
            $query->where('valor', '<=', $filtros['valor_max']);
        }

        if (isset($filtros['quartos_min']) && $filtros['quartos_min'] !== '') {
            $query->where('quartos', '>=', (int) $filtros['quartos_min']);
        }

        if (! empty($filtros['cidade'])) {
            $query->where('cidade', 'like', '%'.$filtros['cidade'].'%');
        }

        if (! empty($filtros['bairro'])) {
            $query->where('bairro', 'like', '%'.$filtros['bairro'].'%');
        }

        if (! empty($filtros['publicado'])) {
            $query->whereNotNull('publicado_em');
        }

        return $query->latest();
    }
}
