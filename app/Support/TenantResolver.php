<?php

namespace App\Support;

use App\Models\Imobiliaria;
use Illuminate\Support\Facades\Cache;

class TenantResolver
{
    public static function findBySubdominio(string $subdominio): ?Imobiliaria
    {
        $ttl = (int) config('imobplus.tenant_cache_ttl', 300);

        return Cache::remember(
            "tenant:subdominio:{$subdominio}",
            $ttl,
            fn () => Imobiliaria::query()
                ->where('subdominio', $subdominio)
                ->where('ativo', true)
                ->first(),
        );
    }

    public static function findByHost(string $host): ?Imobiliaria
    {
        $ttl = (int) config('imobplus.tenant_cache_ttl', 300);

        return Cache::remember(
            "tenant:host:{$host}",
            $ttl,
            fn () => Imobiliaria::query()
                ->where('ativo', true)
                ->where('dominio_custom', $host)
                ->when(config('imobplus.require_domain_verification'), fn ($q) => $q->whereNotNull('dominio_custom_verified_at'))
                ->first(),
        );
    }

    public static function forget(Imobiliaria $imobiliaria): void
    {
        Cache::forget("tenant:subdominio:{$imobiliaria->subdominio}");

        if ($imobiliaria->dominio_custom) {
            Cache::forget("tenant:host:{$imobiliaria->dominio_custom}");
        }
    }
}
