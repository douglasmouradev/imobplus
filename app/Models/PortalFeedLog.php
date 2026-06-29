<?php

namespace App\Models;

use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;

class PortalFeedLog extends Model
{
    use BelongsToImobiliaria;

    protected $fillable = [
        'imobiliaria_id',
        'evento',
        'imoveis_count',
        'erros_count',
        'detalhes',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'detalhes' => 'array',
        ];
    }
}
