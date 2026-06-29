<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\VisitaStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\VisitaResource;
use App\Models\Visita;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitaApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Visita::class);

        $visitas = CorretorVisibility::scope(Visita::query(), $request->user())
            ->latest('agendada_para')
            ->paginate(min($request->integer('per_page', 20), 50));

        return VisitaResource::collection($visitas)->response();
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Visita::class);
        abort_unless($request->user()?->tokenCan('api:write'), 403);

        $data = $request->validate([
            'imovel_id' => ['required', 'integer'],
            'lead_id' => ['nullable', 'integer'],
            'corretor_id' => ['nullable', 'integer'],
            'agendada_para' => ['required', 'date'],
            'notas' => ['nullable', 'string', 'max:2000'],
        ]);

        $visita = Visita::query()->create(array_merge($data, [
            'imobiliaria_id' => TenantContext::id(),
            'status' => VisitaStatus::Pendente,
        ]));

        return (new VisitaResource($visita))->response()->setStatusCode(201);
    }

    public function show(Request $request, Visita $visita): JsonResponse
    {
        $this->authorize('view', $visita);

        return (new VisitaResource($visita))->response();
    }
}
