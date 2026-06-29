<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plano extends Model
{
    /** @use HasFactory<\Database\Factories\PlanoFactory> */
    use HasFactory;

    protected $fillable = [
        'nome',
        'slug',
        'descricao',
        'preco_mensal',
        'stripe_price_id',
        'stripe_product_id',
        'limite_imoveis',
        'limite_usuarios',
        'dias_trial',
        'recursos',
        'ativo',
        'ordem',
    ];

    protected function casts(): array
    {
        return [
            'preco_mensal' => 'decimal:2',
            'recursos' => 'array',
            'ativo' => 'boolean',
        ];
    }

    public function imobiliarias(): HasMany
    {
        return $this->hasMany(Imobiliaria::class);
    }
}
