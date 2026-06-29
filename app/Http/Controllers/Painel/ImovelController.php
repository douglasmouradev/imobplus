<?php

namespace App\Http\Controllers\Painel;

use App\Actions\Imoveis\SaveImovel;
use App\Actions\Imoveis\ServeImovelFoto;
use App\Enums\FinalidadeImovel;
use App\Enums\StatusImovel;
use App\Enums\TipoImovel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Imoveis\StoreImovelRequest;
use App\Http\Requests\Imoveis\UpdateImovelRequest;
use App\Models\Imovel;
use App\Models\ImovelFoto;
use App\Models\User;
use App\Services\TenantContext;
use App\Support\AuditLogger;
use App\Support\CorretorVisibility;
use App\Support\ImovelCaracteristicas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Support\MediaStorage;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ImovelController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Imovel::class);
        $imoveis = CorretorVisibility::scope(Imovel::query(), $request->user())
            ->with(['corretor', 'fotos'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(function ($q) use ($term) {
                    $q->where('titulo', 'like', $term)
                        ->orWhere('descricao', 'like', $term);
                });
            })
            ->when($request->filled('finalidade'), fn ($q) => $q->where('finalidade', $request->string('finalidade')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('corretor_id'), fn ($q) => $q->where('corretor_id', $request->integer('corretor_id')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('painel.imoveis.index', [
            'imoveis' => $imoveis,
            'corretores' => $this->corretores(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Imovel::class);

        return view('painel.imoveis.create', $this->formData());
    }

    public function store(StoreImovelRequest $request, SaveImovel $action): RedirectResponse
    {
        $this->authorize('create', Imovel::class);
        $this->ensureWithinPlanLimit();

        $attributes = array_merge($request->imovelAttributes(), [
            'imobiliaria_id' => TenantContext::id(),
        ]);

        $imovel = $action->execute(null, $attributes, $request->file('fotos', []));

        if ($imovel->publicado_em) {
            AuditLogger::log('imovel.publicado', ['imovel_id' => $imovel->id], $imovel);
        }

        return redirect()
            ->route('painel.imoveis.show', $imovel)
            ->with('status', 'Imóvel cadastrado com sucesso.');
    }

    public function show(Imovel $imovel): View
    {
        $this->authorize('view', $imovel);
        $imovel->load(['corretor', 'fotos']);

        return view('painel.imoveis.show', compact('imovel'));
    }

    public function edit(Imovel $imovel): View
    {
        $this->authorize('update', $imovel);
        $imovel->load('fotos');

        return view('painel.imoveis.edit', array_merge($this->formData(), compact('imovel')));
    }

    public function update(UpdateImovelRequest $request, Imovel $imovel, SaveImovel $action): RedirectResponse
    {
        $this->authorize('update', $imovel);
        $wasPublished = $imovel->publicado_em !== null;
        $imovel = $action->execute(
            $imovel,
            $request->imovelAttributes(),
            $request->file('fotos', []),
        );

        if (! $wasPublished && $imovel->publicado_em) {
            AuditLogger::log('imovel.publicado', ['imovel_id' => $imovel->id], $imovel);
        }

        return redirect()
            ->route('painel.imoveis.show', $imovel)
            ->with('status', 'Imóvel atualizado.');
    }

    public function destroy(Imovel $imovel): RedirectResponse
    {
        $this->authorize('delete', $imovel);
        foreach ($imovel->fotos as $foto) {
            MediaStorage::disk()->delete($foto->caminho);
            if ($foto->thumb_caminho) {
                MediaStorage::disk()->delete($foto->thumb_caminho);
            }
        }

        $imovel->delete();

        return redirect()
            ->route('painel.imoveis.index')
            ->with('status', 'Imóvel removido.');
    }

    public function destroyFoto(Imovel $imovel, ImovelFoto $foto): RedirectResponse
    {
        $this->authorize('update', $imovel);

        abort_unless($foto->imovel_id === $imovel->id, 404);

        MediaStorage::disk()->delete($foto->caminho);
        if ($foto->thumb_caminho) {
            MediaStorage::disk()->delete($foto->thumb_caminho);
        }
        $eraCapa = $foto->capa;
        $foto->delete();

        if ($eraCapa) {
            $imovel->fotos()->orderBy('ordem')->first()?->update(['capa' => true]);
        }

        return back()->with('status', 'Foto removida.');
    }

    public function setCapa(Imovel $imovel, ImovelFoto $foto): RedirectResponse
    {
        $this->authorize('update', $imovel);

        abort_unless($foto->imovel_id === $imovel->id, 404);

        $imovel->fotos()->update(['capa' => false]);
        $foto->update(['capa' => true]);

        return back()->with('status', 'Foto de capa definida.');
    }

    public function showFoto(Imovel $imovel, ImovelFoto $foto, ServeImovelFoto $action): Response
    {
        $this->authorize('view', $imovel);

        return $action->private($imovel, $foto);
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'corretores' => $this->corretores(),
            'tipos' => TipoImovel::cases(),
            'finalidades' => FinalidadeImovel::cases(),
            'statuses' => StatusImovel::cases(),
            'caracteristicasOpcoes' => ImovelCaracteristicas::opcoes(),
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

    private function ensureWithinPlanLimit(): void
    {
        $imobiliaria = TenantContext::get();
        $limite = $imobiliaria?->plano?->limite_imoveis;

        if (! $limite) {
            return;
        }

        $total = Imovel::query()->count();

        if ($total >= $limite) {
            abort(403, "Limite do plano atingido ({$limite} imóveis). Faça upgrade da assinatura.");
        }
    }
}
