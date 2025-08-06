<?php

namespace App\Services;

use App\Services\JikanService;

class AnimeService
{
    protected JikanService $jikan;

    public function __construct(JikanService $jikan)
    {
        $this->jikan = $jikan;
    }

    public function searchAnime(string $query, array $filters = [])
    {
        $params = array_merge(['q' => $query], $filters);
        return $this->jikan->fetch('/anime', $params);
    }

    public function getAnimeDetail(int $id)
    {
        return $this->jikan->fetch("/anime/{$id}");
    }
}
