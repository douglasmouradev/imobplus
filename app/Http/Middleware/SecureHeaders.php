<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $imgSources = ["'self'", 'data:', 'blob:'];

        if ($cdn = config('imobplus.cdn_url')) {
            $imgSources[] = rtrim((string) $cdn, '/');
        }

        if (config('imobplus.media_disk') === 's3') {
            $bucket = config('filesystems.disks.s3.bucket');
            $region = config('filesystems.disks.s3.region', 'us-east-1');

            if ($bucket) {
                $imgSources[] = "https://{$bucket}.s3.{$region}.amazonaws.com";
                $imgSources[] = "https://{$bucket}.s3.amazonaws.com";
            }
        }

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' https://challenges.cloudflare.com https://unpkg.com",
            "style-src 'self' 'unsafe-inline' https://fonts.bunny.net https://unpkg.com",
            "font-src 'self' https://fonts.bunny.net data:",
            'img-src '.implode(' ', array_unique($imgSources)),
            "frame-src https://challenges.cloudflare.com",
            "connect-src 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);

        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
