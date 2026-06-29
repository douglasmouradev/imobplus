<?php

namespace App\Models\Scopes;

use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ImobiliariaScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (TenantContext::isBypassed()) {
            return;
        }

        $imobiliariaId = TenantContext::id();

        if ($imobiliariaId !== null) {
            $builder->where($model->getTable().'.imobiliaria_id', $imobiliariaId);

            return;
        }

        $builder->whereRaw('0 = 1');
    }
}
