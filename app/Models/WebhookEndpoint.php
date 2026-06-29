<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WebhookEndpoint extends Model
{
    protected $fillable = [
        'imobiliaria_id',
        'url',
        'secret',
        'events',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'events' => 'array',
            'ativo' => 'boolean',
        ];
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(WebhookDelivery::class);
    }
}
