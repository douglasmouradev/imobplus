<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Imoveis\SaveImovel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreImovelApiRequest;
use App\Http\Requests\Api\V1\UpdateImovelApiRequest;
use App\Http\Resources\Api\V1\ImovelResource;
use App\Models\Imovel;
use App\Support\AuditLogger;
use App\Support\CorretorVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImovelApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Imovel::class);

        $imoveis = CorretorVisibility::scope(Imovel::query(), $request->user())
            ->with(['corretor', 'fotos'])
            ->latest()
            ->paginate(min($request->integer('per_page', 20), 50));

        return ImovelResource::collection($imoveis)->response();
    }

    public function store(StoreImovelApiRequest $request, SaveImovel $action): JsonResponse
    {
        $this->authorize('create', Imovel::class);
        abort_unless($request->user()?->tokenCan('api:write'), 403);

        $imovel = $action->execute(null, $request->imovelAttributes());

        if ($imovel->publicado_em) {
            AuditLogger::log('imovel.publicado', ['imovel_id' => $imovel->id], $imovel);
        }

        return (new ImovelResource($imovel))->response()->setStatusCode(201);
    }

    public function show(Request $request, Imovel $imovel): JsonResponse
    {
        $this->authorize('view', $imovel);
        $imovel->load(['corretor', 'fotos']);

        return (new ImovelResource($imovel))->response();
    }

    public function update(UpdateImovelApiRequest $request, Imovel $imovel, SaveImovel $action): JsonResponse
    {
        $this->authorize('update', $imovel);
        abort_unless($request->user()?->tokenCan('api:write'), 403);

        $imovel = $action->execute($imovel, $request->patchAttributes());

        return (new ImovelResource($imovel))->response();
    }

    public function destroy(Request $request, Imovel $imovel): JsonResponse
    {
        $this->authorize('delete', $imovel);
        abort_unless($request->user()?->tokenCan('api:write'), 403);

        $imovel->delete();
        AuditLogger::log('imovel.deleted', ['imovel_id' => $imovel->id], $imovel);

        return response()->json(['ok' => true]);
    }
}
