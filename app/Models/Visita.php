<?php

namespace App\Models;

use App\Enums\VisitaStatus;
use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visita extends Model
{
    use BelongsToImobiliaria;

    protected $fillable = [
        'imobiliaria_id',
        'imovel_id',
        'lead_id',
        'corretor_id',
        'agendada_para',
        'status',
        'notas',
        'confirmada_em',
    ];

    protected function casts(): array
    {
        return [
            'agendada_para' => 'datetime',
            'confirmada_em' => 'datetime',
            'status' => VisitaStatus::class,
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

    public function corretor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'corretor_id');
    }
}
