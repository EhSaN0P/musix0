<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PlaylistResource;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlaylistController extends Controller
{
    public function index()
    {
        return PlaylistResource::collection(
            Playlist::with('tracks.artist', 'user')
                ->where('is_public', true)
                ->latest()
                ->paginate(20)
        );
    }

    public function show(Playlist $playlist)
    {
        return new PlaylistResource($playlist->load('tracks.artist', 'user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|string',
            'is_public' => 'boolean',
        ]);

        $playlist = Playlist::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'cover_image' => $validated['cover_image'] ?? null,
            'is_public' => $validated['is_public'] ?? false,
            'slug' => Str::slug($validated['title'] . '-' . uniqid()),
        ]);

        return new PlaylistResource($playlist->load('tracks.artist', 'user'));
    }

    public function addTracks(Request $request, Playlist $playlist)
    {
        $this->authorizeOwner($playlist);

        $validated = $request->validate([
            'track_ids' => 'required|array',
            'track_ids.*' => 'exists:tracks,id',
        ]);

        $playlist->tracks()->syncWithoutDetaching($validated['track_ids']);

        return response()->json([
            'message' => 'Tracks added successfully'
        ]);
    }

    public function removeTrack(Playlist $playlist, Track $track)
    {
        $this->authorizeOwner($playlist);

        $playlist->tracks()->detach($track->id);

        return response()->json(['message' => 'Track removed']);
    }

    public function update(Request $request, Playlist $playlist)
    {
        $this->authorizeOwner($playlist);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string|max:1000',
            'cover_image' => 'sometimes|nullable|string',
            'is_public' => 'sometimes|boolean',
        ]);

        if (isset($validated['title']) && $validated['title'] !== $playlist->title) {
            $validated['slug'] = Str::slug($validated['title'] . '-' . uniqid());
        }

        $playlist->update($validated);

        return new PlaylistResource($playlist->load('tracks.artist', 'user'));
    }

    public function destroy(Playlist $playlist)
    {
        $this->authorizeOwner($playlist);

        $playlist->delete();

        return response()->noContent();
    }

    private function authorizeOwner(Playlist $playlist): void
    {
//        abort_unless($playlist->user_id === auth()->id(), 403);
    }
}
