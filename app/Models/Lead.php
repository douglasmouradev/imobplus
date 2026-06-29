<?php

namespace App\Models;

use App\Enums\LeadEstagio;
use App\Enums\LeadOrigem;
use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use BelongsToImobiliaria, SoftDeletes;

    protected $fillable = [
        'imobiliaria_id',
        'imovel_id',
        'cliente_id',
        'corretor_id',
        'nome',
        'email',
        'telefone',
        'origem',
        'estagio',
        'observacoes',
        'consentimento_at',
        'consentimento_ip',
        'consentimento_versao',
    ];

    protected function casts(): array
    {
        return [
            'origem' => LeadOrigem::class,
            'estagio' => LeadEstagio::class,
            'consentimento_at' => 'datetime',
        ];
    }

    public function imovel(): BelongsTo
    {
        return $this->belongsTo(Imovel::class);
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function corretor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'corretor_id');
    }

    public function interacoes(): HasMany
    {
        return $this->hasMany(LeadInteracao::class)->orderByDesc('realizada_em');
    }

    public function visitas(): HasMany
    {
        return $this->hasMany(Visita::class);
    }

    public function propostas(): HasMany
    {
        return $this->hasMany(Proposta::class);
    }

    public function imobiliaria(): BelongsTo
    {
        return $this->belongsTo(Imobiliaria::class);
    }
}
