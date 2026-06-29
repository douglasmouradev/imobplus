<?php

namespace App\Actions\Leads;

use App\Enums\LeadInteracaoTipo;
use App\Enums\TipoCliente;
use App\Models\Cliente;
use App\Models\Lead;
use App\Models\LeadInteracao;
use Illuminate\Support\Facades\DB;

class ConvertLeadToCliente
{
    public function execute(Lead $lead, ?int $corretorId = null): Cliente
    {
        if ($lead->cliente_id) {
            return $lead->cliente;
        }

        return DB::transaction(function () use ($lead, $corretorId) {
            $cliente = Cliente::query()->create([
                'imobiliaria_id' => $lead->imobiliaria_id,
                'corretor_id' => $corretorId ?? $lead->corretor_id ?? auth()->id(),
                'nome' => $lead->nome,
                'email' => $lead->email,
                'telefone' => $lead->telefone,
                'tipo' => TipoCliente::Comprador,
                'observacoes' => $lead->observacoes,
            ]);

            $lead->update(['cliente_id' => $cliente->id]);

            LeadInteracao::query()->create([
                'lead_id' => $lead->id,
                'user_id' => auth()->id(),
                'tipo' => LeadInteracaoTipo::Nota->value,
                'conteudo' => 'Lead convertido em cliente.',
                'realizada_em' => now(),
            ]);

            return $cliente;
        });
    }
}
