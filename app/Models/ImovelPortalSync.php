<?php

namespace App\Models;

use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImovelPortalSync extends Model
{
    use BelongsToImobiliaria;

    protected $fillable = [
        'imobiliaria_id',
        'imovel_id',
        'portal',
        'status',
        'external_id',
        'error_message',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'synced_at' => 'datetime',
        ];
    }

    public function imovel(): BelongsTo
    {
        return $this->belongsTo(Imovel::class);
    }
}
