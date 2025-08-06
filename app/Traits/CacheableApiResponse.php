<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait CacheableApiResponse
{
    public function cacheApiResponse(string $key, \Closure $callback, int $ttl = 300)
    {
        return Cache::remember($key, $ttl, $callback);
    }
}
