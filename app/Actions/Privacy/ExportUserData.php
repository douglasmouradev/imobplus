<?php

namespace App\Actions\Privacy;

use App\Models\Cliente;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use App\Support\CorretorVisibility;

class ExportUserData
{
    /**
     * @return array<string, mixed>
     */
    public function execute(User $user): array
    {
        $user->load('imobiliaria:id,nome,subdominio', 'roles');

        return [
            'exportado_em' => now()->toIso8601String(),
            'versao_politica' => config('imobplus.legal_version'),
            'usuario' => [
                'nome' => $user->name,
                'email' => $user->email,
                'papeis' => $user->getRoleNames()->values()->all(),
                'email_verificado_em' => $user->email_verified_at?->toIso8601String(),
                'termos_aceitos_em' => $user->terms_accepted_at?->toIso8601String(),
                'versao_politica_aceita' => $user->privacy_version,
                'conta_criada_em' => $user->created_at?->toIso8601String(),
            ],
            'imobiliaria' => $user->imobiliaria ? [
                'nome' => $user->imobiliaria->nome,
                'subdominio' => $user->imobiliaria->subdominio,
                'termos_aceitos_em' => $user->imobiliaria->terms_accepted_at?->toIso8601String(),
            ] : null,
            'dados_operacionais' => $this->exportOperationalData($user),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function exportOperationalData(User $user): array
    {
        if (! $user->imobiliaria_id) {
            return [];
        }

        $leads = $this->scopedQuery(Lead::query(), $user)
            ->latest('updated_at')
            ->limit(500)
            ->get(['id', 'nome', 'email', 'telefone', 'origem', 'estagio', 'observacoes', 'consentimento_at', 'created_at', 'updated_at']);

        $clientes = $this->scopedQuery(Cliente::query(), $user)
            ->latest('updated_at')
            ->limit(500)
            ->get(['id', 'nome', 'email', 'telefone', 'cpf_cnpj', 'tipo', 'observacoes', 'created_at', 'updated_at']);

        $imoveis = $this->scopedQuery(Imovel::query(), $user)
            ->latest('updated_at')
            ->limit(200)
            ->get(['id', 'titulo', 'slug', 'tipo', 'finalidade', 'status', 'valor', 'publicado_em', 'created_at', 'updated_at']);

        return [
            'leads' => $leads->map(fn (Lead $lead) => [
                'id' => $lead->id,
                'nome' => $lead->nome,
                'email' => $lead->email,
                'telefone' => $lead->telefone,
                'origem' => $lead->origem?->value,
                'estagio' => $lead->estagio?->value,
                'observacoes' => $lead->observacoes,
                'consentimento_em' => $lead->consentimento_at?->toIso8601String(),
                'criado_em' => $lead->created_at?->toIso8601String(),
                'atualizado_em' => $lead->updated_at?->toIso8601String(),
            ])->all(),
            'clientes' => $clientes->map(fn (Cliente $cliente) => [
                'id' => $cliente->id,
                'nome' => $cliente->nome,
                'email' => $cliente->email,
                'telefone' => $cliente->telefone,
                'cpf_cnpj' => $cliente->cpf_cnpj,
                'tipo' => $cliente->tipo?->value,
                'observacoes' => $cliente->observacoes,
                'criado_em' => $cliente->created_at?->toIso8601String(),
                'atualizado_em' => $cliente->updated_at?->toIso8601String(),
            ])->all(),
            'imoveis' => $imoveis->map(fn (Imovel $imovel) => [
                'id' => $imovel->id,
                'titulo' => $imovel->titulo,
                'slug' => $imovel->slug,
                'tipo' => $imovel->tipo?->value,
                'finalidade' => $imovel->finalidade?->value,
                'status' => $imovel->status?->value,
                'valor' => $imovel->valor,
                'publicado_em' => $imovel->publicado_em?->toIso8601String(),
                'criado_em' => $imovel->created_at?->toIso8601String(),
                'atualizado_em' => $imovel->updated_at?->toIso8601String(),
            ])->all(),
        ];
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model>  $query
     * @return \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model>
     */
    private function scopedQuery($query, User $user)
    {
        $query->where('imobiliaria_id', $user->imobiliaria_id);

        return CorretorVisibility::scope($query, $user);
    }
}
