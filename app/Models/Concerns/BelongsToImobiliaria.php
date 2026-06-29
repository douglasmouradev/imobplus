<?php

namespace App\Models\Concerns;

use App\Models\Scopes\ImobiliariaScope;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Model;

trait BelongsToImobiliaria
{
    public static function bootBelongsToImobiliaria(): void
    {
        static::addGlobalScope(new ImobiliariaScope);

        static::creating(function (Model $model): void {
            if ($model->imobiliaria_id === null && TenantContext::id() !== null) {
                $model->imobiliaria_id = TenantContext::id();
            }
        });
    }
}
