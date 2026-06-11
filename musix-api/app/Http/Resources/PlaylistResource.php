<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaylistResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => $this->description,
            'cover_image' => $this->cover_image ? asset('storage/' . $this->cover_image) : null,
            'is_public' => (bool) $this->is_public,

            'user' => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ] : null,

            // 🔥 مهم: بدون whenLoaded
            'tracks' => $this->tracks->map(fn ($track) => [
                'id' => $track->id,
                'title' => $track->title,
            ])->values(),

            'tracks_count' => $this->tracks()->count(),

            'created_at' => $this->created_at?->toDateString(),
        ];
    }
}
