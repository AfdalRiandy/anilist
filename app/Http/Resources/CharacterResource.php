<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CharacterResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id ?? $this['mal_id'] ?? null,
            'name' => $this->name ?? $this['name'] ?? null,
            'image_url' => $this->image_url ?? $this['images']['jpg']['image_url'] ?? null,
            'role' => $this->role ?? $this['role'] ?? null,
        ];
    }
}
