<?php

namespace App\Models;

use App\Models\Concerns\BelongsToImobiliaria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadAutomationRule extends Model
{
    use BelongsToImobiliaria;

    protected $fillable = [
        'imobiliaria_id',
        'nome',
        'trigger_event',
        'trigger_config',
        'action',
        'action_config',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'trigger_config' => 'array',
            'action_config' => 'array',
            'ativo' => 'boolean',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(LeadAutomationLog::class, 'rule_id');
    }

    public function imobiliaria(): BelongsTo
    {
        return $this->belongsTo(Imobiliaria::class);
    }
}
