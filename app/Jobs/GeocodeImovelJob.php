<?php

namespace App\Jobs;

use App\Models\Imovel;
use App\Services\Geocoding\GeocodingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GeocodeImovelJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $imovelId) {}

    public function handle(GeocodingService $geocoding): void
    {
        $imovel = Imovel::withoutGlobalScopes()->find($this->imovelId);

        if (! $imovel || ($imovel->latitude && $imovel->longitude)) {
            return;
        }

        $coords = $geocoding->geocode(
            $imovel->endereco ?? [],
            $imovel->cidade,
            $imovel->bairro,
        );

        if ($coords) {
            $imovel->update([
                'latitude' => $coords['latitude'],
                'longitude' => $coords['longitude'],
            ]);
        }
    }
}
