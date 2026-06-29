<?php

namespace App\Http\Controllers\Site;

use App\Actions\Leads\NotifyNovoLead;
use App\Enums\LeadEstagio;
use App\Enums\LeadOrigem;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StorePublicLeadRequest;
use App\Models\Lead;
use App\Services\TenantContext;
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

        $lead = Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'imovel_id' => $data['imovel_id'] ?? null,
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

        $notify->execute($lead);

        return back()->with('status', 'Mensagem enviada! Entraremos em contato em breve.');
    }
}
