<?php

namespace App\Http\Controllers\Painel;

use App\Enums\LeadEstagio;
use App\Enums\VisitaStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Visitas\VisitaRequest;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use App\Models\Visita;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VisitaController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Visita::class);

        $visitas = CorretorVisibility::scope(Visita::query(), $request->user())
            ->with(['imovel', 'lead', 'corretor'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderBy('agendada_para')
            ->paginate(20)
            ->withQueryString();

        return view('painel.visitas.index', [
            'visitas' => $visitas,
            'statuses' => VisitaStatus::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Visita::class);

        return view('painel.visitas.create', $this->formData($request));
    }

    public function store(VisitaRequest $request): RedirectResponse
    {
        $this->authorize('create', Visita::class);

        $visita = Visita::query()->create(array_merge(
            $request->visitaAttributes(),
            ['imobiliaria_id' => TenantContext::id()],
        ));

        Lead::query()
            ->whereKey($visita->lead_id)
            ->update(['estagio' => LeadEstagio::VisitaAgendada]);

        return redirect()
            ->route('painel.visitas.show', $visita)
            ->with('status', 'Visita agendada.');
    }

    public function show(Visita $visita): View
    {
        $this->authorize('view', $visita);
        $visita->load(['imovel', 'lead', 'corretor']);

        return view('painel.visitas.show', [
            'visita' => $visita,
            'statuses' => VisitaStatus::cases(),
        ]);
    }

    public function updateStatus(Request $request, Visita $visita): RedirectResponse
    {
        $this->authorize('update', $visita);

        $request->validate([
            'status' => ['required', Rule::enum(VisitaStatus::class)],
        ]);

        $status = $request->enum('status', VisitaStatus::class);

        $visita->update([
            'status' => $status,
            'confirmada_em' => $status === VisitaStatus::Confirmada ? now() : $visita->confirmada_em,
        ]);

        return back()->with('status', 'Status da visita atualizado.');
    }

    public function destroy(Visita $visita): RedirectResponse
    {
        $this->authorize('delete', $visita);
        $visita->delete();

        return redirect()
            ->route('painel.visitas.index')
            ->with('status', 'Visita removida.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Request $request): array
    {
        $leadId = $request->integer('lead_id') ?: null;
        $imovelId = $request->integer('imovel_id') ?: null;

        return [
            'imoveis' => Imovel::query()->orderBy('titulo')->get(['id', 'titulo']),
            'leads' => Lead::query()->orderBy('nome')->get(['id', 'nome', 'imovel_id']),
            'corretores' => User::query()
                ->where('imobiliaria_id', TenantContext::id())
                ->whereHas('roles', fn ($q) => $q->whereIn('name', ['dono', 'gerente', 'corretor']))
                ->orderBy('name')
                ->get(),
            'selectedLeadId' => $leadId,
            'selectedImovelId' => $imovelId,
            'defaultCorretorId' => $request->user()->id,
        ];
    }
}
