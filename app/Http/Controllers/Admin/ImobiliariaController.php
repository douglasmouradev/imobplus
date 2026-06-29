<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Imobiliaria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ImobiliariaController extends Controller
{
    public function index(Request $request): View
    {
        $imobiliarias = Imobiliaria::query()
            ->with('plano')
            ->withCount(['usuarios', 'imoveis'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(function ($q) use ($term) {
                    $q->where('nome', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('subdominio', 'like', $term);
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                match ($request->string('status')->toString()) {
                    'ativo' => $query->where('ativo', true),
                    'inativo' => $query->where('ativo', false),
                    'trial' => $query->whereNotNull('trial_ends_at')->where('trial_ends_at', '>', now()),
                    default => null,
                };
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.imobiliarias.index', compact('imobiliarias'));
    }

    public function show(Imobiliaria $imobiliaria): View
    {
        $imobiliaria->load(['plano', 'usuarios.roles'])
            ->loadCount(['usuarios', 'imoveis']);

        $assinatura = $imobiliaria->subscription('default');
        $health = app(\App\Services\Admin\TenantHealthService::class)->snapshot($imobiliaria);

        return view('admin.imobiliarias.show', [
            'imobiliaria' => $imobiliaria,
            'assinatura' => $assinatura,
            'health' => $health,
        ]);
    }

    public function toggleStatus(Imobiliaria $imobiliaria): RedirectResponse
    {
        $wasActive = $imobiliaria->ativo;
        $imobiliaria->update(['ativo' => ! $imobiliaria->ativo]);

        if (! $imobiliaria->ativo) {
            \Illuminate\Support\Facades\DB::table('sessions')
                ->whereIn('user_id', $imobiliaria->usuarios()->pluck('id'))
                ->delete();
        }

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'imobiliaria_id' => $imobiliaria->id,
            'acao' => 'admin.imobiliaria.toggle_status',
            'alvo_type' => Imobiliaria::class,
            'alvo_id' => $imobiliaria->id,
            'metadata' => [
                'from' => $wasActive,
                'to' => $imobiliaria->ativo,
            ],
            'ip_address' => request()->ip(),
        ]);

        return back()->with('status', $imobiliaria->ativo
            ? "{$imobiliaria->nome} reativada."
            : "{$imobiliaria->nome} desativada.");
    }
}
