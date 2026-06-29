<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Imovel;
use App\Http\Resources\Api\V1\ImovelResource;
use App\Http\Resources\Api\V1\LeadResource;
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

    public function show(Request $request, Imovel $imovel): JsonResponse
    {
        $this->authorize('view', $imovel);
        $imovel->load(['corretor', 'fotos']);

        return (new ImovelResource($imovel))->response();
    }
}
