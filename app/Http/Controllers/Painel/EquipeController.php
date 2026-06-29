<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Equipe\StoreUserRequest;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Notifications\EquipeInviteNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipeController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $imobiliaria = TenantContext::get();

        return view('painel.equipe.index', [
            'membros' => User::query()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->with('roles')
                ->orderBy('name')
                ->paginate(20),
            'limite' => $imobiliaria->plano?->limite_usuarios,
            'total' => $imobiliaria->usuarios()->count(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        abort_unless(TenantContext::get()?->canAddUser(), 403, 'Limite de usuários do plano atingido.');

        return view('painel.equipe.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $imobiliaria = TenantContext::get();
        abort_unless($imobiliaria?->canAddUser(), 403, 'Limite de usuários do plano atingido.');

        $password = $request->string('password')->toString();

        $user = User::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => Hash::make($password),
        ]);

        $user->assignRole($request->string('role')->toString());
        $user->sendEmailVerificationNotification();
        $user->notify(new EquipeInviteNotification($password, $request->user()));

        AuditLog::query()->create([
            'user_id' => $request->user()->id,
            'imobiliaria_id' => $imobiliaria->id,
            'acao' => 'equipe.store',
            'metadata' => ['membro_id' => $user->id, 'role' => $request->string('role')->toString()],
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('painel.equipe.index')
            ->with('status', 'Membro adicionado à equipe.');
    }

    public function destroy(User $membro): RedirectResponse
    {
        $this->authorize('delete', $membro);

        $membroId = $membro->id;
        $membro->delete();

        AuditLog::query()->create([
            'user_id' => request()->user()->id,
            'imobiliaria_id' => TenantContext::id(),
            'acao' => 'equipe.destroy',
            'metadata' => ['membro_id' => $membroId],
            'ip_address' => request()->ip(),
        ]);

        return redirect()
            ->route('painel.equipe.index')
            ->with('status', 'Membro removido.');
    }

    public function updateRole(Request $request, User $membro): RedirectResponse
    {
        $this->authorize('update', $membro);

        $request->validate([
            'role' => ['required', Rule::in(['gerente', 'corretor'])],
        ]);

        $membro->syncRoles([$request->string('role')->toString()]);

        AuditLog::query()->create([
            'user_id' => $request->user()->id,
            'imobiliaria_id' => TenantContext::id(),
            'acao' => 'equipe.role',
            'metadata' => ['membro_id' => $membro->id, 'role' => $request->string('role')->toString()],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Papel atualizado.');
    }
}
