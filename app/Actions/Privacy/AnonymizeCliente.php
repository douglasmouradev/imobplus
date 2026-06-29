<?php

namespace App\Actions\Privacy;

use App\Models\Cliente;
use App\Models\Lead;

class AnonymizeCliente
{
    public function execute(Cliente $cliente): Cliente
    {
        $cliente->update([
            'nome' => 'Cliente anonimizado #'.$cliente->id,
            'email' => null,
            'telefone' => null,
            'cpf_cnpj' => null,
            'observacoes' => null,
            'endereco' => null,
        ]);

        $cliente->leads()->each(fn (Lead $lead) => app(AnonymizeLead::class)->execute($lead));

        return $cliente->fresh();
    }
}
