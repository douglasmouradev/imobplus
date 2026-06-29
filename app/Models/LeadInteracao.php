<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadInteracao extends Model
{
    protected $table = 'lead_interacoes';

    protected $fillable = [
        'lead_id',
        'user_id',
        'tipo',
        'conteudo',
        'realizada_em',
    ];

    protected function casts(): array
    {
        return [
            'realizada_em' => 'datetime',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->usuario();
    }
}
