<?php

namespace App\Models;

use App\Enums\TipoCliente;
use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use BelongsToImobiliaria, SoftDeletes;

    protected $fillable = [
        'imobiliaria_id',
        'corretor_id',
        'nome',
        'email',
        'telefone',
        'cpf_cnpj',
        'tipo',
        'observacoes',
        'endereco',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => TipoCliente::class,
            'endereco' => 'array',
        ];
    }

    public function imobiliaria(): BelongsTo
    {
        return $this->belongsTo(Imobiliaria::class);
    }

    public function corretor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'corretor_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function contatoPrincipal(): string
    {
        return $this->email ?? $this->telefone ?? '—';
    }
}
