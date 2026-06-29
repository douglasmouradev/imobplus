<?php

namespace App\Support;

use App\Models\Imobiliaria;

class CustomDomainVerifier
{
    public static function verify(Imobiliaria $imobiliaria): bool
    {
        $domain = $imobiliaria->dominio_custom;

        if (! $domain) {
            return false;
        }

        $records = @dns_get_record($domain, DNS_A + DNS_CNAME);

        if (! is_array($records) || $records === []) {
            return false;
        }

        $platformHost = parse_url(config('imobplus.platform_url'), PHP_URL_HOST)
            ?: config('imobplus.domain');

        foreach ($records as $record) {
            if (($record['type'] ?? '') === 'CNAME' && isset($record['target'])) {
                $target = rtrim(strtolower($record['target']), '.');

                if ($target === strtolower($platformHost) || str_ends_with($target, '.'.strtolower($platformHost))) {
                    return true;
                }
            }

            if (($record['type'] ?? '') === 'A' && isset($record['ip'])) {
                $platformIp = gethostbyname($platformHost);

                if ($platformIp !== $platformHost && $record['ip'] === $platformIp) {
                    return true;
                }
            }
        }

        return false;
    }
}
