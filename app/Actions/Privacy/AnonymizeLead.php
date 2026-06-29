<?php

namespace App\Actions\Privacy;

use App\Models\Lead;

class AnonymizeLead
{
    public function execute(Lead $lead): Lead
    {
        $lead->update([
            'nome' => 'Titular anonimizado #'.$lead->id,
            'email' => null,
            'telefone' => null,
            'observacoes' => null,
            'consentimento_at' => null,
            'consentimento_ip' => null,
            'consentimento_versao' => null,
        ]);

        $lead->interacoes()->delete();

        return $lead->fresh();
    }
}
