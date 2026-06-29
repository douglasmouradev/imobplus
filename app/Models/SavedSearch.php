<?php

namespace App\Models;

use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedSearch extends Model
{
    use BelongsToImobiliaria;

    protected $fillable = [
        'imobiliaria_id',
        'user_id',
        'nome',
        'tipo',
        'filtros',
    ];

    protected function casts(): array
    {
        return [
            'filtros' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
