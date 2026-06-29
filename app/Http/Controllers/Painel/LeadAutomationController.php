<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\LeadAutomationRule;
use App\Services\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadAutomationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('configuracoes.gerenciar');

        $imobiliaria = TenantContext::get();

        return view('painel.automacao.index', [
            'rules' => LeadAutomationRule::query()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->orderBy('id')
                ->get(),
            'logs' => \App\Models\LeadAutomationLog::query()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->latest('created_at')
                ->limit(20)
                ->with('lead')
                ->get(),
        ]);
    }

    public function toggle(LeadAutomationRule $rule): RedirectResponse
    {
        $this->authorize('configuracoes.gerenciar');

        abort_unless($rule->imobiliaria_id === TenantContext::id(), 404);

        $rule->update(['ativo' => ! $rule->ativo]);

        return back()->with('status', $rule->ativo ? 'Regra ativada.' : 'Regra desativada.');
    }
}
