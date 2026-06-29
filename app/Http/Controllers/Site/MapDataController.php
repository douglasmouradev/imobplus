<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Imovel;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;

class MapDataController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $imobiliaria = TenantContext::get();

        $imoveis = Imovel::query()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->whereNotNull('publicado_em')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('fotos')
            ->get(['id', 'slug', 'titulo', 'valor', 'latitude', 'longitude', 'bairro', 'cidade']);

        return response()->json([
            'imoveis' => $imoveis->map(fn (Imovel $i) => [
                'id' => $i->id,
                'titulo' => $i->titulo,
                'valor' => (float) $i->valor,
                'lat' => (float) $i->latitude,
                'lng' => (float) $i->longitude,
                'url' => route('site.imovel', [$imobiliaria->subdominio, $i]),
                'bairro' => $i->bairro,
            ]),
        ]);
    }
}
