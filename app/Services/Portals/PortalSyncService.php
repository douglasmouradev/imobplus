<?php

namespace App\Services\Portals;

use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\ImovelPortalSync;
use App\Services\Portals\Drivers\OlxPortalDriver;
use App\Services\Portals\Drivers\VivaRealPortalDriver;
use App\Services\Portals\Drivers\ZapPortalDriver;
use App\Support\PortalFeedBuilder;

class PortalSyncService
{
    /** @var array<string, PortalDriver> */
    private array $drivers;

    public function __construct(ZapPortalClient $zapClient)
    {
        $this->drivers = [
            'zap' => new ZapPortalDriver($zapClient),
            'vivareal' => new VivaRealPortalDriver,
            'olx' => new OlxPortalDriver,
        ];
    }

    /**
     * @return list<ImovelPortalSync>
     */
    public function syncImovel(Imovel $imovel): array
    {
        if (! config('imobplus.portals.sync_enabled', true)) {
            return [];
        }

        $results = [];

        foreach ($this->enabledDrivers() as $name => $driver) {
            $results[] = $driver->sync($imovel);
        }

        return $results;
    }

    public function syncImobiliaria(Imobiliaria $imobiliaria): int
    {
        $count = 0;
        $imoveis = PortalFeedBuilder::published($imobiliaria);

        foreach ($imoveis as $imovel) {
            $this->syncImovel($imovel);
            $count++;
        }

        return $count;
    }

    /**
     * @return array<string, PortalDriver>
     */
    public function enabledDrivers(): array
    {
        $names = config('imobplus.portals.drivers', ['zap', 'vivareal', 'olx']);

        return collect($names)
            ->filter(fn (string $name) => isset($this->drivers[$name]))
            ->mapWithKeys(fn (string $name) => [$name => $this->drivers[$name]])
            ->all();
    }

    /**
     * @return array{total: int, synced: int, error: int, pending: int}
     */
    public function statsFor(Imobiliaria $imobiliaria): array
    {
        $query = ImovelPortalSync::query()->where('imobiliaria_id', $imobiliaria->id);

        return [
            'total' => (clone $query)->count(),
            'synced' => (clone $query)->where('status', 'synced')->count(),
            'error' => (clone $query)->where('status', 'error')->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
        ];
    }
}
