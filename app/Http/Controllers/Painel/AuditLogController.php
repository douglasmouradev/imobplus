<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('configuracoes.gerenciar');

        $logs = AuditLog::query()
            ->where('imobiliaria_id', TenantContext::id())
            ->with('usuario')
            ->when($request->filled('acao'), fn ($q) => $q->where('acao', 'like', '%'.$request->string('acao').'%'))
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->integer('user_id')))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('painel.atividade.index', [
            'logs' => $logs,
            'usuarios' => TenantContext::get()?->usuarios()->orderBy('name')->get(['id', 'name']) ?? collect(),
        ]);
    }
}
