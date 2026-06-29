@php
    use App\Support\PlanFeatures;

    $nav = [
        ['route' => 'painel.dashboard', 'label' => 'Visão geral', 'match' => 'painel.dashboard'],
        ['route' => 'painel.imoveis.index', 'label' => 'Imóveis', 'match' => 'painel.imoveis.*'],
        ['route' => 'painel.clientes.index', 'label' => 'Clientes', 'match' => 'painel.clientes.*'],
        ['route' => 'painel.leads.index', 'label' => 'Leads', 'match' => 'painel.leads.*'],
    ];

    if (PlanFeatures::has(auth()->user()->imobiliaria, 'agenda')) {
        $nav[] = ['route' => 'painel.visitas.index', 'label' => 'Visitas', 'match' => 'painel.visitas.*'];
    }

    if (PlanFeatures::has(auth()->user()->imobiliaria, 'propostas')) {
        $nav[] = ['route' => 'painel.propostas.index', 'label' => 'Propostas', 'match' => 'painel.propostas.*'];
        $nav[] = ['route' => 'painel.contratos.index', 'label' => 'Contratos', 'match' => 'painel.contratos.*'];
    }

    if (PlanFeatures::has(auth()->user()->imobiliaria, 'financeiro') && auth()->user()->can('financeiro.ver')) {
        $nav[] = ['route' => 'painel.comissoes.index', 'label' => 'Comissões', 'match' => 'painel.comissoes.*'];
    }

    if (PlanFeatures::has(auth()->user()->imobiliaria, 'api') && auth()->user()->can('configuracoes.gerenciar')) {
        $nav[] = ['route' => 'painel.integracoes.index', 'label' => 'Integrações', 'match' => 'painel.integracoes.*'];
    }

    $nav[] = ['route' => 'painel.equipe.index', 'label' => 'Equipe', 'match' => 'painel.equipe.*'];

    if (auth()->user()->can('configuracoes.gerenciar')) {
        $nav[] = ['route' => 'painel.relatorios.index', 'label' => 'Relatórios', 'match' => 'painel.relatorios.*'];
        $nav[] = ['route' => 'painel.atividade.index', 'label' => 'Atividade', 'match' => 'painel.atividade.*'];
        $nav[] = ['route' => 'painel.portais.index', 'label' => 'Portais', 'match' => 'painel.portais.*'];
        $nav[] = ['route' => 'painel.automacao.index', 'label' => 'Automação', 'match' => 'painel.automacao.*'];
        $nav[] = ['route' => 'painel.importacao.index', 'label' => 'Importar', 'match' => 'painel.importacao.*'];
        $nav[] = ['route' => 'painel.configuracoes.edit', 'label' => 'Configurações', 'match' => 'painel.configuracoes.*'];
    }

    $nav[] = ['route' => 'billing.index', 'label' => 'Assinatura', 'match' => 'billing.*'];
    $nav[] = ['route' => 'painel.perfil', 'label' => 'Meu perfil', 'match' => 'painel.perfil*'];
@endphp

<div class="px-6 py-8">
    <x-ui.logo href="{{ route('painel.dashboard') }}" variant="light" size="sm" />
    <p class="mt-3 text-xs uppercase tracking-widest text-white/50">{{ auth()->user()->imobiliaria?->nome }}</p>
</div>

<nav class="flex-1 space-y-1 px-3">
    @foreach ($nav as $item)
        <a href="{{ route($item['route']) }}"
           @if (! empty($closeOnNavigate))
               data-mobile-menu-close
           @endif
           @class([
               'ui-nav-link',
               'ui-nav-link-active' => request()->routeIs($item['match']),
               'ui-nav-link-inactive' => ! request()->routeIs($item['match']),
           ])>
            {{ $item['label'] }}
        </a>
    @endforeach
</nav>

<div class="border-t border-white/10 p-4">
    <p class="truncate text-sm text-white/90">{{ auth()->user()->name }}</p>
    <p class="truncate text-xs text-white/50">{{ auth()->user()->email }}</p>
    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf
        <button type="submit" class="text-xs text-white/60 transition hover:text-white">Sair</button>
    </form>
</div>
