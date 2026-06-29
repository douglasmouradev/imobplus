<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Imovel;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompareController extends Controller
{
    public function index(Request $request): View
    {
        $imobiliaria = TenantContext::get();
        $ids = array_filter(array_map('intval', explode(',', (string) $request->input('ids', ''))));

        $imoveis = Imovel::query()
            ->whereIn('id', $ids)
            ->whereNotNull('publicado_em')
            ->with('fotos')
            ->get();

        return view('site.compare', compact('imobiliaria', 'imoveis'));
    }
}
