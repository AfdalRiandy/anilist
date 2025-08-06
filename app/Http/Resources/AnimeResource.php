<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AnimeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id ?? $this['mal_id'] ?? null,
            'title' => $this->title ?? $this['title'] ?? null,
            'image_url' => $this->image_url ?? $this['images']['jpg']['image_url'] ?? null,
            'score' => $this->score ?? $this['score'] ?? null,
            'synopsis' => $this->synopsis ?? $this['synopsis'] ?? null,
        ];
    }
}
