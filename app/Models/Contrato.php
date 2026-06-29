<?php

namespace App\Models;

use App\Enums\ContratoStatus;
use App\Enums\ContratoTipo;
use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contrato extends Model
{
    use BelongsToImobiliaria;

    protected $fillable = [
        'imobiliaria_id',
        'proposta_id',
        'tipo',
        'campos_dinamicos',
        'pdf_path',
        'status',
        'inicio',
        'fim',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => ContratoTipo::class,
            'status' => ContratoStatus::class,
            'campos_dinamicos' => 'array',
            'inicio' => 'date',
            'fim' => 'date',
        ];
    }

    public function proposta(): BelongsTo
    {
        return $this->belongsTo(Proposta::class);
    }

    public function comissoes(): HasMany
    {
        return $this->hasMany(Comissao::class);
    }
}
