<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\SavedSearch;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SavedSearchController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:80'],
            'tipo' => ['required', 'in:imoveis,leads'],
            'filtros' => ['required', 'array'],
        ]);

        $search = SavedSearch::query()->create([
            'imobiliaria_id' => TenantContext::id(),
            'user_id' => $request->user()->id,
            'nome' => $request->string('nome'),
            'tipo' => $request->string('tipo'),
            'filtros' => $request->input('filtros'),
        ]);

        return response()->json(['id' => $search->id, 'nome' => $search->nome]);
    }

    public function destroy(SavedSearch $savedSearch): JsonResponse
    {
        abort_unless($savedSearch->user_id === auth()->id(), 403);

        $savedSearch->delete();

        return response()->json(['ok' => true]);
    }
}
