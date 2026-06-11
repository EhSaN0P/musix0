<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArtistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'title' => $this->name,
            'type' => $this->type,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'bio' => $this->bio,
            'instagram' => $this->instagram,
            'youtube' => $this->youtube,
            'spotify' => $this->spotify,
            'followers_count' => $this->followers_count,
            'tracks_count' => $this->whenCounted('tracks'),
            'tracks' => TrackResource::collection($this->whenLoaded('tracks')),
            'albums' => AlbumResource::collection($this->whenLoaded('albums')),
            'created_at' => $this->created_at?->toDateString(),
        ];
    }
}
