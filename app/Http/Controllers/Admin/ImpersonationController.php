<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Imobiliaria;
use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function start(Imobiliaria $imobiliaria): RedirectResponse
    {
        $target = $imobiliaria->usuarios()
            ->whereHas('roles', fn ($q) => $q->where('name', 'dono'))
            ->first()
            ?? $imobiliaria->usuarios()->oldest()->first();

        if (! $target) {
            return back()->withErrors(['impersonate' => 'Esta imobiliária não possui usuários.']);
        }

        session([
            'impersonator_id' => Auth::id(),
            'impersonation_started_at' => now()->timestamp,
        ]);

        AuditLog::query()->create([
            'user_id' => Auth::id(),
            'imobiliaria_id' => $imobiliaria->id,
            'acao' => 'impersonation.start',
            'alvo_type' => User::class,
            'alvo_id' => $target->id,
            'metadata' => ['imobiliaria' => $imobiliaria->nome],
            'ip_address' => request()->ip(),
        ]);

        Auth::login($target);
        TenantContext::set($imobiliaria);

        return redirect()->route('painel.dashboard')
            ->with('status', "Você está acessando como {$imobiliaria->nome}.");
    }

    public function stop(): RedirectResponse
    {
        $impersonatorId = session('impersonator_id');

        if (! $impersonatorId) {
            return redirect()->route('admin.dashboard');
        }

        $admin = User::query()->find($impersonatorId);

        if (! $admin?->isSuperAdmin()) {
            session()->forget(['impersonator_id', 'impersonation_started_at']);
            TenantContext::clear();
            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['auth' => 'Sessão de suporte inválida. Faça login novamente.']);
        }

        AuditLog::query()->create([
            'user_id' => $admin->id,
            'acao' => 'impersonation.stop',
            'metadata' => ['target_user_id' => Auth::id()],
            'ip_address' => request()->ip(),
        ]);

        session()->forget(['impersonator_id', 'impersonation_started_at']);
        TenantContext::clear();

        Auth::login($admin);

        return redirect()->route('admin.dashboard')
            ->with('status', 'Sessão de suporte encerrada.');
    }
}
