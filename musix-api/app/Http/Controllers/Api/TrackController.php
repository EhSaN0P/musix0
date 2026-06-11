<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrackResource;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::with('artist', 'album', 'genres')
            ->where('type', 'original')
            ->latest()
            ->paginate(20);

        return TrackResource::collection($tracks);
    }

    public function show(Track $track)
    {
        $track->load('artist', 'album', 'genres');

        $related = Track::with('artist', 'album')
            ->where('artist_id', $track->artist_id)
            ->where('id', '!=', $track->id)
            ->take(6)
            ->get();

        return response()->json([
            'track' => new TrackResource($track),
            'related' => TrackResource::collection($related),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'artist_id' => 'required|exists:artists,id',
            'album_id' => 'nullable|exists:albums,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:original,remix',
            'cover_image' => 'nullable|string',
            'audio_file' => 'nullable|string',
            'lyrics' => 'nullable|string',
        ]);

        $track = Track::create($validated);

        return new TrackResource(
            $track->load('artist', 'album', 'genres')
        );
    }

    public function update(Request $request, Track $track)
    {
        $validated = $request->validate([
            'artist_id' => 'sometimes|exists:artists,id',
            'album_id' => 'sometimes|nullable|exists:albums,id',
            'title' => 'sometimes|string|max:255',
            'type' => 'sometimes|in:original,remix',
            'cover_image' => 'sometimes|nullable|string',
            'audio_file' => 'sometimes|nullable|string',
            'lyrics' => 'sometimes|nullable|string',
        ]);

        $track->update($validated);

        return new TrackResource(
            $track->load('artist', 'album', 'genres')
        );
    }

    public function destroy(Track $track)
    {
        $track->delete();

        return response()->noContent();
    }
}
