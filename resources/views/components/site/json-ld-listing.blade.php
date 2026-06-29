@php
    $capa = $imovel->fotos->firstWhere('capa', true) ?? $imovel->fotos->first();
    $imageUrl = $capa
        ? route('site.imovel.foto', ['subdominio' => $imobiliaria->subdominio, 'imovel' => $imovel, 'foto' => $capa])
        : asset('images/apple-touch-icon.png');

    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'RealEstateListing',
        'name' => $imovel->titulo,
        'description' => str($imovel->descricao)->squish()->limit(300)->value() ?: $imovel->titulo,
        'url' => route('site.imovel', ['subdominio' => $imobiliaria->subdominio, 'imovel' => $imovel]),
        'datePosted' => $imovel->publicado_em?->toIso8601String(),
        'image' => $imageUrl,
        'offers' => [
            '@type' => 'Offer',
            'price' => (float) $imovel->valor,
            'priceCurrency' => 'BRL',
            'availability' => 'https://schema.org/InStock',
        ],
        'address' => filled($imovel->endereco)
            ? array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => trim(($imovel->endereco['logradouro'] ?? '').', '.($imovel->endereco['numero'] ?? ''), ', '),
                'addressLocality' => $imovel->endereco['cidade'] ?? null,
                'addressRegion' => $imovel->endereco['uf'] ?? null,
                'postalCode' => $imovel->endereco['cep'] ?? null,
                'addressCountry' => 'BR',
            ])
            : null,
        'floorSize' => $imovel->area_m2
            ? ['@type' => 'QuantitativeValue', 'value' => (float) $imovel->area_m2, 'unitCode' => 'MTK']
            : null,
        'numberOfRooms' => $imovel->quartos ?: null,
    ]);
@endphp

@push('meta')
    <script type="application/ld+json">@json($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
@endpush
