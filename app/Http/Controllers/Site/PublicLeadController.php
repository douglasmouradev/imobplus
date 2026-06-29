<?php

namespace App\Http\Controllers\Site;

use App\Actions\Leads\NotifyNovoLead;
use App\Enums\LeadEstagio;
use App\Enums\LeadOrigem;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StorePublicLeadRequest;
use App\Models\Consentimento;
use App\Models\Lead;
use App\Services\TenantContext;
use App\Support\LeadAssignment;
use Illuminate\Http\RedirectResponse;

class PublicLeadController extends Controller
{
    public function store(StorePublicLeadRequest $request, NotifyNovoLead $notify): RedirectResponse
    {
        if ($request->filled('website')) {
            return back()->with('status', 'Mensagem enviada! Entraremos em contato em breve.');
        }

        $imobiliaria = TenantContext::get();
        $data = $request->validated();

        $corretorId = LeadAssignment::nextCorretor($imobiliaria);

        $lead = Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'imovel_id' => $data['imovel_id'] ?? null,
            'corretor_id' => $corretorId,
            'nome' => $data['nome'],
            'email' => $data['email'],
            'telefone' => $data['telefone'] ?? null,
            'origem' => LeadOrigem::Formulario,
            'estagio' => LeadEstagio::Novo,
            'observacoes' => $data['mensagem'] ?? null,
            'consentimento_at' => now(),
            'consentimento_ip' => $request->ip(),
            'consentimento_versao' => config('imobplus.legal_version'),
        ]);

        Consentimento::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email' => $data['email'] ?? null,
            'finalidade' => 'contato_site',
            'versao' => config('imobplus.legal_version'),
            'consentido_em' => now(),
            'ip_address' => $request->ip(),
            'metadata' => ['lead_id' => $lead->id],
        ]);

        $notify->execute($lead);

        return back()->with('status', 'Mensagem enviada! Entraremos em contato em breve.');
    }
}
