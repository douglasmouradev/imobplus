<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Leads\NotifyNovoLead;
use App\Enums\LeadEstagio;
use App\Enums\LeadOrigem;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreLeadApiRequest;
use App\Http\Resources\Api\V1\LeadResource;
use App\Models\Lead;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Lead::class);

        $leads = CorretorVisibility::scope(Lead::query(), $request->user())
            ->with(['imovel', 'corretor'])
            ->when($request->filled('estagio'), fn ($q) => $q->where('estagio', $request->string('estagio')))
            ->latest()
            ->paginate(min($request->integer('per_page', 20), 50));

        return LeadResource::collection($leads)->response();
    }

    public function store(StoreLeadApiRequest $request, NotifyNovoLead $notify): JsonResponse
    {
        $this->authorize('create', Lead::class);

        $lead = Lead::query()->create([
            'imobiliaria_id' => TenantContext::id(),
            'nome' => $request->string('nome')->toString(),
            'email' => $request->input('email'),
            'telefone' => $request->input('telefone'),
            'origem' => $request->enum('origem', LeadOrigem::class) ?? LeadOrigem::Site,
            'estagio' => $request->enum('estagio', LeadEstagio::class) ?? LeadEstagio::Novo,
            'observacoes' => $request->input('observacoes'),
            'imovel_id' => $request->input('imovel_id'),
        ]);

        $notify->execute($lead);

        return (new LeadResource($lead->load('imovel')))->response()->setStatusCode(201);
    }

    public function show(Request $request, Lead $lead): JsonResponse
    {
        $this->authorize('view', $lead);
        $lead->load(['imovel', 'corretor', 'interacoes']);

        return (new LeadResource($lead))->response();
    }

    public function update(Request $request, Lead $lead): JsonResponse
    {
        $this->authorize('update', $lead);
        abort_unless($request->user()?->tokenCan('api:write'), 403);

        $request->validate([
            'estagio' => ['sometimes', Rule::enum(LeadEstagio::class)],
            'observacoes' => ['nullable', 'string', 'max:5000'],
        ]);

        $lead->update($request->only(['observacoes']));

        if ($request->filled('estagio')) {
            $lead->update(['estagio' => $request->enum('estagio', LeadEstagio::class)]);
        }

        return (new LeadResource($lead->fresh()))->response();
    }
}
