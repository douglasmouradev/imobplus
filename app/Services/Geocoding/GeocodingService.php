<?php

namespace App\Services\Geocoding;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeocodingService
{
    /**
     * @param  array<string, mixed>  $endereco
     * @return array{latitude: float, longitude: float}|null
     */
    public function geocode(array $endereco, ?string $cidade = null, ?string $bairro = null): ?array
    {
        if (! config('imobplus.geocoding.enabled', true)) {
            return null;
        }

        $cep = preg_replace('/\D/', '', (string) ($endereco['cep'] ?? ''));

        if (strlen($cep) === 8) {
            $fromCep = $this->geocodeFromCep($cep);

            if ($fromCep) {
                return $fromCep;
            }
        }

        $parts = array_filter([
            $endereco['logradouro'] ?? null,
            $endereco['numero'] ?? null,
            $bairro ?? ($endereco['bairro'] ?? null),
            $cidade ?? ($endereco['cidade'] ?? null),
            $endereco['uf'] ?? null,
            'Brasil',
        ]);

        if (count($parts) < 2) {
            return null;
        }

        return $this->geocodeFromNominatim(implode(', ', $parts));
    }

    /**
     * @return array{latitude: float, longitude: float}|null
     */
    private function geocodeFromCep(string $cep): ?array
    {
        try {
            $response = Http::timeout(8)->get("https://brasilapi.com.br/api/cep/v2/{$cep}");

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();
            $location = $data['location']['coordinates'] ?? null;

            if (! is_array($location) || count($location) < 2) {
                return null;
            }

            return [
                'longitude' => (float) $location[0],
                'latitude' => (float) $location[1],
            ];
        } catch (\Throwable $e) {
            Log::debug('Geocoding CEP failed', ['cep' => $cep, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * @return array{latitude: float, longitude: float}|null
     */
    private function geocodeFromNominatim(string $query): ?array
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders(['User-Agent' => config('imobplus.geocoding.user_agent', 'ImobPlus/1.0')])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $query,
                    'format' => 'json',
                    'limit' => 1,
                    'countrycodes' => 'br',
                ]);

            if (! $response->successful()) {
                return null;
            }

            $result = $response->json()[0] ?? null;

            if (! $result) {
                return null;
            }

            return [
                'latitude' => (float) $result['lat'],
                'longitude' => (float) $result['lon'],
            ];
        } catch (\Throwable $e) {
            Log::debug('Geocoding Nominatim failed', ['query' => $query, 'error' => $e->getMessage()]);

            return null;
        }
    }
}
