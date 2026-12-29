<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

/** Versioned cache: any admin save bumps the version, so no key list has to be maintained. */
class Cms
{
    public static function remember(string $key, Closure $callback): mixed
    {
        return Cache::remember('cms.'.static::version().'.'.$key, now()->addDay(), $callback);
    }

    public static function version(): int
    {
        return (int) Cache::get('cms.version', 1);
    }

    public static function bust(): void
    {
        Cache::forever('cms.version', static::version() + 1);
    }
}
