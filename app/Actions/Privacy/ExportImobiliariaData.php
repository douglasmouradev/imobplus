<?php

namespace App\Actions\Privacy;

use App\Models\AuditLog;
use App\Models\Cliente;
use App\Models\Comissao;
use App\Models\Contrato;
use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\Proposta;
use App\Models\User;
use App\Models\Visita;
use App\Models\WebhookDelivery;
use App\Models\WebhookEndpoint;

class ExportImobiliariaData
{
    /**
     * @return array<string, mixed>
     */
    public function execute(Imobiliaria $imobiliaria): array
    {
        $id = $imobiliaria->id;

        return [
            'exportado_em' => now()->toIso8601String(),
            'versao_politica' => config('imobplus.legal_version'),
            'imobiliaria' => [
                'nome' => $imobiliaria->nome,
                'subdominio' => $imobiliaria->subdominio,
                'dominio_custom' => $imobiliaria->dominio_custom,
                'email' => $imobiliaria->email,
                'telefone' => $imobiliaria->telefone,
                'configuracoes' => $imobiliaria->configuracoes,
                'termos_aceitos_em' => $imobiliaria->terms_accepted_at?->toIso8601String(),
            ],
            'equipe' => User::query()->where('imobiliaria_id', $id)->with('roles')->get()->map(fn (User $u) => [
                'id' => $u->id,
                'nome' => $u->name,
                'email' => $u->email,
                'papeis' => $u->getRoleNames()->values()->all(),
                'criado_em' => $u->created_at?->toIso8601String(),
            ])->all(),
            'imoveis' => Imovel::withoutGlobalScopes()->where('imobiliaria_id', $id)->get()->map(fn (Imovel $i) => [
                'id' => $i->id,
                'titulo' => $i->titulo,
                'slug' => $i->slug,
                'status' => $i->status?->value,
                'valor' => $i->valor,
                'endereco' => $i->endereco,
                'publicado_em' => $i->publicado_em?->toIso8601String(),
            ])->all(),
            'clientes' => Cliente::withoutGlobalScopes()->where('imobiliaria_id', $id)->get()->map(fn (Cliente $c) => [
                'id' => $c->id,
                'nome' => $c->nome,
                'email' => $c->email,
                'telefone' => $c->telefone,
            ])->all(),
            'leads' => Lead::withoutGlobalScopes()->where('imobiliaria_id', $id)->get()->map(fn (Lead $l) => [
                'id' => $l->id,
                'nome' => $l->nome,
                'email' => $l->email,
                'telefone' => $l->telefone,
                'origem' => $l->origem?->value,
                'estagio' => $l->estagio?->value,
            ])->all(),
            'visitas' => Visita::withoutGlobalScopes()->where('imobiliaria_id', $id)->get()->map(fn (Visita $v) => [
                'id' => $v->id,
                'imovel_id' => $v->imovel_id,
                'lead_id' => $v->lead_id,
                'status' => $v->status?->value,
                'agendada_para' => $v->agendada_para?->toIso8601String(),
            ])->all(),
            'propostas' => Proposta::withoutGlobalScopes()->where('imobiliaria_id', $id)->get()->map(fn (Proposta $p) => [
                'id' => $p->id,
                'lead_id' => $p->lead_id,
                'imovel_id' => $p->imovel_id,
                'valor_proposto' => $p->valor_proposto,
                'status' => $p->status?->value,
            ])->all(),
            'contratos' => Contrato::withoutGlobalScopes()->where('imobiliaria_id', $id)->get()->map(fn (Contrato $c) => [
                'id' => $c->id,
                'tipo' => $c->tipo?->value,
                'status' => $c->status?->value,
                'campos_dinamicos' => $c->campos_dinamicos,
            ])->all(),
            'comissoes' => Comissao::withoutGlobalScopes()->where('imobiliaria_id', $id)->get()->map(fn (Comissao $c) => [
                'id' => $c->id,
                'corretor_id' => $c->corretor_id,
                'valor' => $c->valor,
                'status_pagamento' => $c->status_pagamento?->value,
            ])->all(),
            'audit_logs' => AuditLog::query()->where('imobiliaria_id', $id)->latest()->limit(1000)->get()->map(fn (AuditLog $a) => [
                'acao' => $a->acao,
                'metadata' => $a->metadata,
                'em' => $a->created_at?->toIso8601String(),
            ])->all(),
            'webhooks' => WebhookEndpoint::query()->where('imobiliaria_id', $id)->get()->map(fn (WebhookEndpoint $w) => [
                'url' => $w->url,
                'events' => $w->events,
                'ativo' => $w->ativo,
            ])->all(),
        ];
    }
}
