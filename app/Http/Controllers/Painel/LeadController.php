<?php

namespace App\Http\Controllers\Painel;

use App\Actions\Privacy\AnonymizeLead;
use App\Support\AuditLogger;
use App\Actions\Leads\ConvertLeadToCliente;
use App\Actions\Leads\NotifyNovoLead;
use App\Enums\LeadEstagio;
use App\Enums\LeadOrigem;
use App\Enums\LeadInteracaoTipo;
use App\Http\Controllers\Controller;
use App\Http\Requests\Leads\LeadRequest;
use App\Http\Requests\Leads\StoreInteracaoRequest;
use App\Models\Cliente;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\LeadInteracao;
use App\Models\Proposta;
use App\Models\Visita;
use App\Models\User;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Lead::class);

        $limitePorColuna = 20;
        $baseQuery = CorretorVisibility::scope(Lead::query(), $request->user());

        $totais = (clone $baseQuery)
            ->selectRaw('estagio, count(*) as total')
            ->groupBy('estagio')
            ->pluck('total', 'estagio');

        $colunas = collect(LeadEstagio::cases())->mapWithKeys(function (LeadEstagio $estagio) use ($baseQuery, $limitePorColuna) {
            $items = (clone $baseQuery)
                ->where('estagio', $estagio)
                ->with(['imovel', 'cliente', 'corretor'])
                ->orderByDesc('updated_at')
                ->limit($limitePorColuna)
                ->get();

            return [$estagio->value => $items];
        });

        return view('painel.leads.index', [
            'colunas' => $colunas,
            'totais' => $totais,
            'limitePorColuna' => $limitePorColuna,
            'estagios' => LeadEstagio::cases(),
        ]);
    }

    public function kanbanColumn(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Lead::class);

        $request->validate([
            'estagio' => ['required', Rule::enum(LeadEstagio::class)],
            'offset' => ['integer', 'min:0'],
            'limit' => ['integer', 'min:1', 'max:50'],
        ]);

        $estagio = $request->enum('estagio', LeadEstagio::class);
        $offset = $request->integer('offset', 0);
        $limit = $request->integer('limit', 20);

        $query = CorretorVisibility::scope(Lead::query(), $request->user())
            ->where('estagio', $estagio)
            ->with(['imovel', 'cliente', 'corretor'])
            ->orderByDesc('updated_at');

        $total = (clone $query)->count();
        $leads = $query->offset($offset)->limit($limit)->get();

        return response()->json([
            'leads' => $leads->map(fn (Lead $lead) => [
                'id' => $lead->id,
                'nome' => $lead->nome,
                'email' => $lead->email,
                'telefone' => $lead->telefone,
                'imovel_titulo' => $lead->imovel?->titulo,
                'update_url' => route('painel.leads.estagio', $lead),
                'show_url' => route('painel.leads.show', $lead),
                'can_update' => $request->user()->can('update', $lead),
            ]),
            'has_more' => ($offset + $limit) < $total,
            'total' => $total,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Lead::class);

        return view('painel.leads.create', $this->formData());
    }

    public function store(LeadRequest $request, NotifyNovoLead $notify): RedirectResponse
    {
        $this->authorize('create', Lead::class);

        $lead = Lead::query()->create(array_merge(
            $request->leadAttributes(),
            ['imobiliaria_id' => TenantContext::id()],
        ));

        $notify->execute($lead);

        return redirect()
            ->route('painel.leads.show', $lead)
            ->with('status', 'Lead cadastrado.');
    }

    public function show(Lead $lead): View
    {
        $this->authorize('view', $lead);
        $lead->load(['imovel', 'cliente', 'corretor', 'interacoes.user', 'imobiliaria']);

        $timeline = collect();

        foreach ($lead->interacoes as $interacao) {
            $timeline->push([
                'tipo' => 'interacao',
                'label' => LeadInteracaoTipo::from($interacao->tipo)->label(),
                'data' => $interacao->realizada_em,
                'usuario' => $interacao->user?->name,
                'conteudo' => $interacao->conteudo,
            ]);
        }

        Visita::query()->where('lead_id', $lead->id)->each(function (Visita $visita) use ($timeline) {
            $timeline->push([
                'tipo' => 'visita',
                'label' => 'Visita '.$visita->status->label(),
                'data' => $visita->agendada_para,
                'usuario' => $visita->corretor?->name,
                'conteudo' => $visita->notas,
            ]);
        });

        Proposta::query()->where('lead_id', $lead->id)->each(function (Proposta $proposta) use ($timeline) {
            $timeline->push([
                'tipo' => 'proposta',
                'label' => 'Proposta #'.$proposta->id,
                'data' => $proposta->created_at,
                'usuario' => null,
                'conteudo' => $proposta->status->label(),
                'url' => route('painel.propostas.show', $proposta),
            ]);
        });

        return view('painel.leads.show', [
            'lead' => $lead,
            'tiposInteracao' => LeadInteracaoTipo::cases(),
            'timeline' => $timeline->sortByDesc('data')->values(),
            'whatsappApiEnabled' => app(\App\Services\WhatsApp\WhatsAppService::class)->isApiEnabled(),
            'whatsappUrl' => $lead->telefone && $lead->imobiliaria
                ? app(\App\Services\WhatsApp\WhatsAppService::class)->buildUrl(
                    $lead->imobiliaria,
                    $lead->telefone,
                    $lead->imobiliaria->config('mensagem_whatsapp', 'Olá!'),
                )
                : null,
        ]);
    }

    public function edit(Lead $lead): View
    {
        $this->authorize('update', $lead);

        return view('painel.leads.edit', array_merge($this->formData(), compact('lead')));
    }

    public function update(LeadRequest $request, Lead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);
        $lead->update($request->leadAttributes());

        return redirect()
            ->route('painel.leads.show', $lead)
            ->with('status', 'Lead atualizado.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $this->authorize('delete', $lead);
        $lead->delete();

        return redirect()
            ->route('painel.leads.index')
            ->with('status', 'Lead removido.');
    }

    public function anonymize(Lead $lead, AnonymizeLead $action): RedirectResponse
    {
        $this->authorize('delete', $lead);

        $action->execute($lead);

        return back()->with('status', 'Dados pessoais do lead anonimizados.');
    }

    public function updateEstagio(Request $request, Lead $lead): RedirectResponse|JsonResponse
    {
        $this->authorize('update', $lead);

        $request->validate([
            'estagio' => ['required', Rule::enum(LeadEstagio::class)],
        ]);

        $lead->update(['estagio' => $request->enum('estagio', LeadEstagio::class)]);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', 'Estágio atualizado.');
    }

    public function convertToCliente(Lead $lead, ConvertLeadToCliente $action): RedirectResponse
    {
        $this->authorize('update', $lead);

        if ($lead->cliente_id) {
            return redirect()
                ->route('painel.clientes.show', $lead->cliente_id)
                ->with('status', 'Este lead já está vinculado a um cliente.');
        }

        $cliente = $action->execute($lead);

        AuditLogger::log('lead.convertido', ['lead_id' => $lead->id, 'cliente_id' => $cliente->id], $lead);

        return redirect()
            ->route('painel.clientes.show', $cliente)
            ->with('status', 'Lead convertido em cliente com sucesso.');
    }

    public function storeInteracao(StoreInteracaoRequest $request, Lead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);

        LeadInteracao::query()->create([
            'lead_id' => $lead->id,
            'user_id' => $request->user()->id,
            'tipo' => $request->enum('tipo', LeadInteracaoTipo::class)->value,
            'conteudo' => $request->string('conteudo')->toString(),
            'realizada_em' => $request->date('realizada_em') ?? now(),
        ]);

        return back()->with('status', 'Interação registrada.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'estagios' => LeadEstagio::cases(),
            'origens' => LeadOrigem::cases(),
            'imoveis' => Imovel::query()->orderBy('titulo')->get(['id', 'titulo']),
            'clientes' => Cliente::query()->orderBy('nome')->get(['id', 'nome']),
            'corretores' => User::query()
                ->where('imobiliaria_id', TenantContext::id())
                ->whereHas('roles', fn ($q) => $q->whereIn('name', ['dono', 'gerente', 'corretor']))
                ->orderBy('name')
                ->get(),
        ];
    }
}

