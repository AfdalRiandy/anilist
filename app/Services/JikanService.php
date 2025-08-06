<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class JikanService
{
    protected string $baseUrl = 'https://api.jikan.moe/v4';


    public function fetch(string $endpoint, array $params = [], int $ttl = 300)
    {
        $url = $this->baseUrl . $endpoint;
        $cacheKey = 'jikan_' . md5($url . json_encode($params));
        return Cache::remember($cacheKey, $ttl, function () use ($url, $params) {
            $response = Http::get($url, $params);
            return $response->json();
        });
    }

    public function getAnime(int $id)
    {
        return $this->fetch("/anime/{$id}");
    }

    public function getCharacter(int $id)
    {
        return $this->fetch("/characters/{$id}");
    }

    // (duplikat, dihapus)
}