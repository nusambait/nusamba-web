<?php

namespace App\Support;

/**
 * Absolute URL on the official address (APP_URL) for canonical, og:url, the sitemap and robots.txt.
 * Falls back to the request host only when APP_URL is empty.
 */
class CanonicalUrl
{
    public static function to(string $path): string
    {
        $base = rtrim((string) config('app.url'), '/');

        return $base !== '' ? $base.'/'.ltrim($path, '/') : url($path);
    }
}
