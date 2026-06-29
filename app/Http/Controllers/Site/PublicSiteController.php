<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Imovel;
use App\Services\TenantContext;
use App\Support\MediaStorage;
use App\Support\SiteSeo;
use App\Support\TenantBranding;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): Response
    {
        $imobiliaria = TenantContext::get();

        $destaques = Imovel::query()
            ->whereNotNull('publicado_em')
            ->where('status', 'disponivel')
            ->with(['fotos'])
            ->latest('publicado_em')
            ->limit(6)
            ->get();

        $seo = SiteSeo::home($imobiliaria);

        return response()
            ->view('site.home', compact('imobiliaria', 'destaques', 'seo'))
            ->header('Cache-Control', 'public, max-age=300');
    }

    public function imoveis(Request $request): Response
    {
        $imobiliaria = TenantContext::get();

        $imoveis = $this->publishedQuery($request)
            ->paginate(12)
            ->withQueryString();

        $seo = SiteSeo::imoveis($imobiliaria, $imoveis->total());

        return response()
            ->view('site.imoveis', compact('imobiliaria', 'imoveis', 'seo'))
            ->header('Cache-Control', 'public, max-age=120');
    }

    public function imovel(string $subdominio, Imovel $imovel): View
    {
        abort_unless($imovel->publicado_em !== null, 404);

        $imovel->load(['fotos', 'corretor']);
        $imobiliaria = TenantContext::get();
        $seo = SiteSeo::imovel($imobiliaria, $imovel);

        $capa = $imovel->fotos->firstWhere('capa', true) ?? $imovel->fotos->first();
        $seo['image'] = $capa
            ? route('site.imovel.foto', ['subdominio' => $imobiliaria->subdominio, 'imovel' => $imovel, 'foto' => $capa])
            : null;
        $seo['type'] = 'article';

        return view('site.imovel', compact('imobiliaria', 'imovel', 'seo'));
    }

    public function contato(): View|Response
    {
        $imobiliaria = TenantContext::get();
        $seo = SiteSeo::contato($imobiliaria);

        return response()
            ->view('site.contato', compact('imobiliaria', 'seo'))
            ->header('Cache-Control', 'public, max-age=600');
    }

    public function sobre(): View
    {
        $imobiliaria = TenantContext::get();
        $texto = $imobiliaria->config('sobre_texto')
            ?: "{$imobiliaria->nome} — imobiliária de confiança. Entre em contato para conhecer nosso portfólio.";

        return view('site.sobre', compact('imobiliaria', 'texto'));
    }

    public function logo(): Response
    {
        $imobiliaria = TenantContext::get();
        $path = TenantBranding::logoPath($imobiliaria);

        abort_unless($path && MediaStorage::disk()->exists($path), 404);

        return response(MediaStorage::disk()->get($path), 200, [
            'Content-Type' => MediaStorage::disk()->mimeType($path) ?? 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function sitemap(): Response
    {
        $imobiliaria = TenantContext::get();

        $imoveis = Imovel::query()
            ->whereNotNull('publicado_em')
            ->orderByDesc('publicado_em')
            ->limit(5000)
            ->get(['id', 'slug', 'updated_at', 'publicado_em']);

        return response()
            ->view('site.sitemap', compact('imobiliaria', 'imoveis'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $imobiliaria = TenantContext::get();

        $totalPublicados = Imovel::query()->whereNotNull('publicado_em')->count();

        $lines = [
            'User-agent: *',
            'Allow: /',
            '',
            'Sitemap: '.route('site.sitemap', $imobiliaria->subdominio),
        ];

        if ($totalPublicados > 5000) {
            $lines[] = '# Catálogo grande — considere sitemap index em versões futuras';
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    private function publishedQuery(Request $request)
    {
        return Imovel::query()
            ->whereNotNull('publicado_em')
            ->with(['fotos'])
            ->when($request->filled('finalidade'), fn ($q) => $q->where('finalidade', $request->string('finalidade')))
            ->when($request->filled('tipo'), fn ($q) => $q->where('tipo', $request->string('tipo')))
            ->when($request->filled('quartos'), fn ($q) => $q->where('quartos', '>=', (int) $request->input('quartos')))
            ->when($request->filled('preco_min'), fn ($q) => $q->where('valor', '>=', (float) $request->input('preco_min')))
            ->when($request->filled('preco_max'), fn ($q) => $q->where('valor', '<=', (float) $request->input('preco_max')))
            ->when($request->filled('cidade'), fn ($q) => $q->where('cidade', 'like', '%'.$request->string('cidade').'%'))
            ->when($request->filled('bairro'), fn ($q) => $q->where('bairro', 'like', '%'.$request->string('bairro').'%'))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(function ($query) use ($term) {
                    $query->where('titulo', 'like', $term)
                        ->orWhere('bairro', 'like', $term)
                        ->orWhere('cidade', 'like', $term);
                });
            })
            ->latest('publicado_em');
    }
}
