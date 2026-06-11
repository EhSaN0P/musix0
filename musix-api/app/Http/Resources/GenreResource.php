<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GenreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'type' => 'genre',
            'tracks_count' => $this->whenCounted('tracks'),
            'tracks' => TrackResource::collection($this->whenLoaded('tracks')),
        ];
    }
}
