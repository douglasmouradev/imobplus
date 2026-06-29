<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('site.home', $imobiliaria->subdominio) }}</loc>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('site.imoveis', $imobiliaria->subdominio) }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('site.contato', $imobiliaria->subdominio) }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    @foreach ($imoveis as $imovel)
        <url>
            <loc>{{ route('site.imovel', ['subdominio' => $imobiliaria->subdominio, 'imovel' => $imovel]) }}</loc>
            <lastmod>{{ ($imovel->updated_at ?? $imovel->publicado_em)->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
</urlset>
