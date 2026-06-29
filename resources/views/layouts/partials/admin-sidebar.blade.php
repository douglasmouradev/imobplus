@php
    $links = [
        ['route' => 'admin.dashboard', 'label' => 'Visão geral', 'match' => 'admin.dashboard'],
        ['route' => 'admin.imobiliarias.index', 'label' => 'Imobiliárias', 'match' => 'admin.imobiliarias.*'],
        ['route' => 'admin.planos.index', 'label' => 'Planos', 'match' => 'admin.planos.*'],
    ];
@endphp

<div class="px-6 py-8">
    <x-ui.logo :href="route('admin.dashboard')" variant="light" size="sm" />
    <p class="mt-3 text-xs uppercase tracking-widest text-white/50">Plataforma</p>
</div>

<nav class="flex-1 space-y-1 px-3">
    @foreach ($links as $link)
        <a href="{{ route($link['route']) }}"
           @if (! empty($closeOnNavigate))
               data-mobile-menu-close
           @endif
           @class([
               'ui-nav-link',
               'ui-nav-link-active' => request()->routeIs($link['match']),
               'ui-nav-link-inactive' => ! request()->routeIs($link['match']),
           ])>
            {{ $link['label'] }}
        </a>
    @endforeach
</nav>

<div class="border-t border-white/10 p-4">
    <p class="truncate text-sm text-white/90">{{ auth()->user()->name }}</p>
    <p class="truncate text-xs text-white/50">{{ auth()->user()->email }}</p>
    <div class="mt-4 flex flex-col gap-2">
        <a href="{{ route('home') }}" class="text-xs text-white/60 transition hover:text-white">Ver site</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-xs text-white/60 transition hover:text-white">Sair</button>
        </form>
    </div>
</div>
