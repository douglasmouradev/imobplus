<?php

namespace App\Services;

use App\Models\Imobiliaria;

class TenantContext
{
    private static ?Imobiliaria $imobiliaria = null;

    private static bool $bypass = false;

    public static function set(?Imobiliaria $imobiliaria): void
    {
        self::$imobiliaria = $imobiliaria;
    }

    public static function get(): ?Imobiliaria
    {
        return self::$imobiliaria;
    }

    public static function id(): ?int
    {
        return self::$imobiliaria?->id;
    }

    public static function bypass(bool $bypass = true): void
    {
        self::$bypass = $bypass;
    }

    public static function isBypassed(): bool
    {
        return self::$bypass;
    }

    public static function clear(): void
    {
        self::$imobiliaria = null;
        self::$bypass = false;
    }
}
