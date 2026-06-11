<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class AlbumResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => Str::slug($this->slug),
            'name' => $this->name,
            'title' => $this->name,
            'type' => 'album',
            'release_date' => $this->release_date,
            'cover_image' => $this->cover_image ? asset('storage/' . $this->cover_image) : null,
            'artist' => $this->whenLoaded('artist', fn () => [
                'id' => $this->artist->id,
                'name' => $this->artist->name,
                'slug' => $this->artist->slug,
                'image' => $this->artist->image ? asset('storage/' . $this->artist->image) : null,
            ]),
            'tracks' => TrackResource::collection($this->whenLoaded('tracks')),
            'created_at' => $this->created_at?->toDateString(),
        ];
    }
}
