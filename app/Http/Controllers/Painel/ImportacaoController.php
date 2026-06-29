<?php

namespace App\Http\Controllers\Painel;

use App\Actions\Imoveis\ImportImoveisCsv;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ImportacaoController extends Controller
{
    public function index(): View
    {
        $this->authorize('create', \App\Models\Imovel::class);

        return view('painel.importacao.index');
    }

    public function store(ImportImoveisCsv $import): RedirectResponse
    {
        $this->authorize('create', \App\Models\Imovel::class);

        request()->validate([
            'csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $result = $import->execute(request()->file('csv')->getRealPath());

        return back()->with([
            'status' => "Importados {$result['imported']} imóveis.",
            'import_errors' => $result['errors'],
        ]);
    }
}
