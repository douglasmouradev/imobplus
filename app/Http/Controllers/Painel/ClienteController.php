<?php

namespace App\Http\Controllers\Painel;

use App\Actions\Privacy\AnonymizeCliente;
use App\Enums\TipoCliente;
use App\Http\Controllers\Controller;
use App\Http\Requests\Clientes\ClienteRequest;
use App\Models\Cliente;
use App\Models\User;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Cliente::class);

        $clientes = CorretorVisibility::scope(Cliente::query(), $request->user())
            ->with('corretor')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(function ($q) use ($term) {
                    $q->where('nome', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('telefone', 'like', $term);
                });
            })
            ->when($request->filled('tipo'), fn ($q) => $q->where('tipo', $request->string('tipo')))
            ->when($request->filled('corretor_id'), fn ($q) => $q->where('corretor_id', $request->integer('corretor_id')))
            ->orderBy('nome')
            ->paginate(20)
            ->withQueryString();

        return view('painel.clientes.index', [
            'clientes' => $clientes,
            'corretores' => $this->corretores(),
            'tipos' => TipoCliente::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Cliente::class);

        return view('painel.clientes.create', $this->formData());
    }

    public function store(ClienteRequest $request): RedirectResponse
    {
        $this->authorize('create', Cliente::class);

        $cliente = Cliente::query()->create(array_merge(
            $request->clienteAttributes(),
            ['imobiliaria_id' => TenantContext::id()],
        ));

        return redirect()
            ->route('painel.clientes.show', $cliente)
            ->with('status', 'Cliente cadastrado com sucesso.');
    }

    public function show(Cliente $cliente): View
    {
        $this->authorize('view', $cliente);
        $cliente->load('corretor');

        return view('painel.clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente): View
    {
        $this->authorize('update', $cliente);

        return view('painel.clientes.edit', array_merge($this->formData(), compact('cliente')));
    }

    public function update(ClienteRequest $request, Cliente $cliente): RedirectResponse
    {
        $this->authorize('update', $cliente);
        $cliente->update($request->clienteAttributes());

        return redirect()
            ->route('painel.clientes.show', $cliente)
            ->with('status', 'Cliente atualizado.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        $this->authorize('delete', $cliente);
        $cliente->delete();

        return redirect()
            ->route('painel.clientes.index')
            ->with('status', 'Cliente removido.');
    }

    public function anonymize(Cliente $cliente, AnonymizeCliente $action): RedirectResponse
    {
        $this->authorize('delete', $cliente);

        $action->execute($cliente);

        return back()->with('status', 'Dados pessoais do cliente anonimizados.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'corretores' => $this->corretores(),
            'tipos' => TipoCliente::cases(),
        ];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, User>
     */
    private function corretores()
    {
        return User::query()
            ->where('imobiliaria_id', TenantContext::id())
            ->whereHas('roles', fn ($q) => $q->whereIn('name', ['dono', 'gerente', 'corretor']))
            ->orderBy('name')
            ->get();
    }
}
