<?php

namespace App\Support;

use App\Models\Imobiliaria;

class PlanFeatures
{
    public static function has(?Imobiliaria $imobiliaria, string $feature): bool
    {
        if (! $imobiliaria) {
            return false;
        }

        $recursos = $imobiliaria->plano?->recursos ?? [];

        return in_array($feature, $recursos, true);
    }

    /**
     * @return list<string>
     */
    public static function labels(): array
    {
        return [
            'site_publico' => 'Site público',
            'crm_basico' => 'CRM básico',
            'crm_completo' => 'CRM completo',
            'agenda' => 'Agenda de visitas',
            'propostas' => 'Propostas e contratos',
            'financeiro' => 'Comissões e financeiro',
            'api' => 'API REST',
            'ia_assistente' => 'Assistente de IA',
        ];
    }

    public static function label(string $feature): string
    {
        return self::labels()[$feature] ?? $feature;
    }
}
