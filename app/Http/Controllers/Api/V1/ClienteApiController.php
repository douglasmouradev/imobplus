<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ClienteResource;
use App\Models\Cliente;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Cliente::class);

        $clientes = CorretorVisibility::scope(Cliente::query(), $request->user())
            ->with('corretor')
            ->latest()
            ->paginate(min($request->integer('per_page', 20), 50));

        return ClienteResource::collection($clientes)->response();
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Cliente::class);
        abort_unless($request->user()?->tokenCan('api:write'), 403);

        $data = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'corretor_id' => ['nullable', 'integer'],
        ]);

        $cliente = Cliente::query()->create(array_merge($data, [
            'imobiliaria_id' => TenantContext::id(),
        ]));

        return (new ClienteResource($cliente))->response()->setStatusCode(201);
    }

    public function show(Request $request, Cliente $cliente): JsonResponse
    {
        $this->authorize('view', $cliente);
        $cliente->load('corretor');

        return (new ClienteResource($cliente))->response();
    }
}
