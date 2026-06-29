<?php

namespace App\Models;

use App\Enums\ComissaoStatusPagamento;
use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comissao extends Model
{
    use BelongsToImobiliaria;

    protected $table = 'comissoes';

    protected $fillable = [
        'imobiliaria_id',
        'corretor_id',
        'contrato_id',
        'valor',
        'percentual',
        'status_pagamento',
        'vencimento',
        'pago_em',
    ];

    protected function casts(): array
    {
        return [
            'valor' => 'decimal:2',
            'percentual' => 'decimal:2',
            'status_pagamento' => ComissaoStatusPagamento::class,
            'vencimento' => 'date',
            'pago_em' => 'date',
        ];
    }

    public function corretor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'corretor_id');
    }

    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class);
    }
}
