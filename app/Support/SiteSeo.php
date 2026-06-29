<?php

namespace App\Support;

use App\Models\Imobiliaria;
use App\Models\Imovel;

class SiteSeo
{
    public static function home(Imobiliaria $imobiliaria): array
    {
        return [
            'title' => "{$imobiliaria->nome} — Imóveis premium",
            'description' => "Encontre imóveis de alto padrão com {$imobiliaria->nome}. Venda e aluguel com atendimento especializado.",
            'url' => route('site.home', $imobiliaria->subdominio),
        ];
    }

    public static function imoveis(Imobiliaria $imobiliaria, int $total): array
    {
        return [
            'title' => "Imóveis — {$imobiliaria->nome}",
            'description' => "{$total} imóveis disponíveis para venda e aluguel em {$imobiliaria->nome}.",
            'url' => route('site.imoveis', $imobiliaria->subdominio),
        ];
    }

    public static function imovel(Imobiliaria $imobiliaria, Imovel $imovel): array
    {
        $descricao = $imovel->descricao
            ? str($imovel->descricao)->squish()->limit(160)->value()
            : "{$imovel->titulo} — {$imovel->finalidade->label()} por {$imobiliaria->nome}";

        return [
            'title' => "{$imovel->titulo} — {$imobiliaria->nome}",
            'description' => $descricao,
            'url' => route('site.imovel', ['subdominio' => $imobiliaria->subdominio, 'imovel' => $imovel]),
            'type' => 'article',
        ];
    }

    public static function contato(Imobiliaria $imobiliaria): array
    {
        return [
            'title' => "Contato — {$imobiliaria->nome}",
            'description' => "Entre em contato com {$imobiliaria->nome}. Tire dúvidas sobre imóveis e agende uma visita.",
            'url' => route('site.contato', $imobiliaria->subdominio),
        ];
    }

    /**
     * @param  array{title: string, description: string, url: string, type?: string, image?: string|null}  $seo
     */
    public static function image(array $seo, Imobiliaria $imobiliaria): string
    {
        return $seo['image'] ?? asset('images/apple-touch-icon.png');
    }
}
