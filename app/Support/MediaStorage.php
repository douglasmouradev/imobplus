<?php

namespace App\Support;

use App\Services\TenantContext;
use Illuminate\Support\Facades\Storage;

class MediaStorage
{
    public static function diskName(): string
    {
        return (string) config('imobplus.media_disk', 'local');
    }

    public static function disk()
    {
        return Storage::disk(self::diskName());
    }

    public static function tenantPath(?int $imobiliariaId, string $path): string
    {
        $imobiliariaId ??= TenantContext::id();
        $path = ltrim($path, '/');

        if ($imobiliariaId) {
            return 'tenants/'.$imobiliariaId.'/'.$path;
        }

        return $path;
    }
}
