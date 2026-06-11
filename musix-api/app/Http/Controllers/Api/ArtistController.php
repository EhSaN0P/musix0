<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArtistResource;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtistController extends Controller
{
    public function index()
    {
        return ArtistResource::collection(
            Artist::where('type', 'artist')->withCount('tracks')->latest()->paginate(20)
        );
    }

    public function show(Artist $artist)
    {
        return response()->json([
            'artist' => new ArtistResource($artist->load('tracks.artist', 'albums.artist')),
        ]);
    }

    public function update(Request $request, Artist $artist)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'type' => 'sometimes|in:artist,remixer',
            'image' => 'sometimes|nullable|string',
            'bio' => 'sometimes|nullable|string',
            'instagram' => 'sometimes|nullable|string',
            'youtube' => 'sometimes|nullable|string',
            'spotify' => 'sometimes|nullable|string',
        ]);

        if (isset($validated['name']) && $validated['name'] !== $artist->name) {
            $validated['slug'] = Str::slug($validated['name'] . '-' . uniqid());
        }

        $artist->update($validated);

        return new ArtistResource($artist->load('tracks.artist', 'albums.artist'));
    }
}
