<?php

namespace App\Support;

use App\Models\Imobiliaria;
use App\Support\MediaStorage;

class TenantBranding
{
    public static function primaryColor(Imobiliaria $imobiliaria): ?string
    {
        $color = $imobiliaria->config('cor_primaria');

        if (! is_string($color) || ! preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            return null;
        }

        return $color;
    }

    public static function logoPath(Imobiliaria $imobiliaria): ?string
    {
        $path = $imobiliaria->config('logo_path');

        return is_string($path) && $path !== '' ? $path : null;
    }

    public static function hasLogo(Imobiliaria $imobiliaria): bool
    {
        $path = self::logoPath($imobiliaria);

        return $path && MediaStorage::disk()->exists($path);
    }
}
