<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class ProcessingStatus
{
    public static function markPdfGenerating(string $type, int $id): void
    {
        Cache::put(self::pdfKey($type, $id), true, now()->addMinutes(10));
    }

    public static function clearPdf(string $type, int $id): void
    {
        Cache::forget(self::pdfKey($type, $id));
    }

    public static function isPdfGenerating(string $type, int $id): bool
    {
        return (bool) Cache::get(self::pdfKey($type, $id));
    }

    public static function markFotoProcessing(int $fotoId): void
    {
        Cache::put(self::fotoKey($fotoId), true, now()->addMinutes(10));
    }

    public static function clearFoto(int $fotoId): void
    {
        Cache::forget(self::fotoKey($fotoId));
    }

    public static function isFotoProcessing(int $fotoId): bool
    {
        return (bool) Cache::get(self::fotoKey($fotoId));
    }

    private static function pdfKey(string $type, int $id): string
    {
        return "processing.pdf.{$type}.{$id}";
    }

    private static function fotoKey(int $fotoId): string
    {
        return "processing.foto.{$fotoId}";
    }
}
