<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'type' => $this->type,
            'cover_image' => $this->cover_image ? asset('storage/' . $this->cover_image) : null,
            'audio_file' => $this->audio_file ? asset('storage/' . $this->audio_file) : null,
            'lyrics' => $this->lyrics,
            'play_count' => $this->play_count,
            'artist' => $this->whenLoaded('artist', fn () => [
                'id' => $this->artist->id,
                'name' => $this->artist->name,
                'slug' => $this->artist->slug,
                'image' => $this->artist->image ? asset('storage/' . $this->artist->image) : null,
                'type' => $this->artist->type,
            ]),
            'album' => $this->whenLoaded('album', fn () => $this->album ? [
                'id' => $this->album->id,
                'name' => $this->album->name,
                'slug' => $this->album->slug,
                'cover_image' => $this->album->cover_image ? asset('storage/' . $this->album->cover_image) : null,
                'type' => 'album',
            ] : null),
            'genres' => $this->whenLoaded('genres', fn () => $this->genres->map(fn ($genre) => [
                'id' => $genre->id,
                'name' => $genre->name,
                'slug' => $genre->slug,
            ])),
            'created_at' => $this->created_at?->toDateString(),
        ];
    }
}
