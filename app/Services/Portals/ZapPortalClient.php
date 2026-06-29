<?php

namespace App\Services\Portals;

use App\Models\Imovel;
use App\Support\Money;
use App\Support\PortalFeedBuilder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZapPortalClient
{
    /**
     * @return array{external_id: string, response: array<string, mixed>|null}
     */
    public function publish(Imovel $imovel): array
    {
        $imobiliaria = $imovel->imobiliaria ?? $imovel->imobiliaria()->first();
        $apiKey = $imobiliaria?->config('portal_zap_api_key');
        $apiUrl = rtrim((string) ($imobiliaria?->config('portal_zap_api_url') ?: config('imobplus.portals.zap_api_url', '')), '/');

        if (! $apiKey || ! $apiUrl) {
            return [
                'external_id' => 'feed:'.$imovel->slug,
                'response' => null,
            ];
        }

        $imovel->loadMissing('fotos');

        $payload = [
            'external_id' => (string) $imovel->id,
            'listing_id' => $imovel->slug,
            'title' => $imovel->titulo,
            'description' => strip_tags((string) $imovel->descricao),
            'type' => PortalFeedBuilder::tipoPortal($imovel->tipo),
            'transaction' => PortalFeedBuilder::finalidadePortal($imovel->finalidade),
            'price' => (float) $imovel->valor,
            'area' => $imovel->area_m2 ? (float) $imovel->area_m2 : null,
            'bedrooms' => $imovel->quartos,
            'bathrooms' => $imovel->banheiros,
            'garages' => $imovel->vagas,
            'city' => $imovel->cidade,
            'neighborhood' => $imovel->bairro,
            'state' => $imovel->endereco['uf'] ?? null,
            'latitude' => $imovel->latitude ? (float) $imovel->latitude : null,
            'longitude' => $imovel->longitude ? (float) $imovel->longitude : null,
            'photos' => $imovel->fotos->map(function ($foto) use ($imovel, $imobiliaria) {
                $url = $imobiliaria
                    ? route('site.imovel.foto', [$imobiliaria->subdominio, $imovel, $foto])
                    : null;

                return [
                    'url' => $url,
                    'primary' => (bool) $foto->capa,
                ];
            })->filter(fn ($p) => $p['url'])->values()->all(),
            'published_at' => $imovel->publicado_em?->toIso8601String(),
            'feed_url' => $imobiliaria ? route('site.feed', $imobiliaria->subdominio) : null,
        ];

        try {
            $response = Http::timeout(30)
                ->withToken($apiKey)
                ->acceptJson()
                ->post("{$apiUrl}/listings", $payload);

            if (! $response->successful()) {
                throw new \RuntimeException('ZAP API HTTP '.$response->status().': '.$response->body());
            }

            $body = $response->json();
            $externalId = (string) ($body['id'] ?? $body['listing_id'] ?? 'zap-'.$imovel->id);

            return ['external_id' => $externalId, 'response' => is_array($body) ? $body : null];
        } catch (\Throwable $e) {
            Log::warning('ZAP portal sync failed', [
                'imovel_id' => $imovel->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
