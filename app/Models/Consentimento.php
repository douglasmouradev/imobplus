<?php

namespace App\Models;

use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;

class Consentimento extends Model
{
    use BelongsToImobiliaria;

    protected $fillable = [
        'imobiliaria_id',
        'email',
        'finalidade',
        'versao',
        'consentido_em',
        'ip_address',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'consentido_em' => 'datetime',
            'metadata' => 'array',
        ];
    }
}
