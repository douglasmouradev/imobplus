<?php

namespace App\Models;

use App\Enums\PropostaStatus;
use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Proposta extends Model
{
    use BelongsToImobiliaria;

    protected $fillable = [
        'imobiliaria_id',
        'imovel_id',
        'lead_id',
        'valor_proposto',
        'status',
        'pdf_path',
        'negociacao',
    ];

    protected function casts(): array
    {
        return [
            'valor_proposto' => 'decimal:2',
            'status' => PropostaStatus::class,
            'negociacao' => 'array',
        ];
    }

    public function imovel(): BelongsTo
    {
        return $this->belongsTo(Imovel::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function contrato(): HasOne
    {
        return $this->hasOne(Contrato::class);
    }
}
