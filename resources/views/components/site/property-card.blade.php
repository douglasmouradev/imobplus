@props(['imovel', 'imobiliaria'])

@php
    use App\Support\Money;
    $capa = $imovel->fotos->firstWhere('capa', true) ?? $imovel->fotos->first();
    $url = route('site.imovel', ['subdominio' => $imobiliaria->subdominio, 'imovel' => $imovel]);
@endphp

<a href="{{ $url }}" {{ $attributes->class(['group ui-card ui-card-hover block overflow-hidden p-0']) }}>
    <div class="ui-property-card-image">
        @if ($capa)
            <img src="{{ $capa->publicUrl($imobiliaria->subdominio, true) }}" alt="{{ $imovel->titulo }}" loading="lazy">
        @else
            <div class="ui-property-placeholder">
                <svg class="h-10 w-10 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        @endif
    </div>
    <div class="p-4">
        <div class="flex items-center justify-between gap-2">
            <x-ui.badge variant="accent">{{ $imovel->finalidade->label() }}</x-ui.badge>
            @if ($imovel->area_m2)
                <span class="text-xs text-ink-muted">{{ number_format($imovel->area_m2, 0, ',', '.') }} m²</span>
            @endif
        </div>
        <p class="mt-2 font-medium leading-snug line-clamp-2">{{ $imovel->titulo }}</p>
        @if ($imovel->enderecoCompleto())
            <p class="mt-1 text-xs text-ink-muted line-clamp-1">{{ $imovel->endereco['bairro'] ?? $imovel->enderecoCompleto() }}</p>
        @endif
        <p class="ui-stat-value mt-3 text-xl">{{ Money::format($imovel->valor) }}</p>
        <button type="button" data-compare-add="{{ $imovel->id }}" class="mt-2 text-xs text-accent hover:underline" @click.stop>Comparar</button>
    </div>
</a>
