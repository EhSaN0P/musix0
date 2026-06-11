<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlbumResource;
use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        return AlbumResource::collection(Album::with('artist')->latest()->paginate(20));
    }

    public function show(Album $album)
    {
        return response()->json([
            'album' => new AlbumResource($album->load('tracks.artist', 'artist')),
        ]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'artist_id' => 'required|exists:artists,id',
            'name' => 'required|string|max:255',
            'cover_image' => 'nullable|string',
            'release_date' => 'nullable|date',
        ]);

        $album = Album::create($validated);

        return response()->json([
            'message' => 'Album created successfully',
            'album' => new AlbumResource(
                $album->load('tracks.artist', 'artist')
            ),
        ], 201);
    }

    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'artist_id' => 'sometimes|exists:artists,id',
            'name' => 'sometimes|string|max:255',
            'cover_image' => 'sometimes|nullable|string',
            'release_date' => 'sometimes|nullable|date',
        ]);

        $album->update($validated);

        return new AlbumResource(
            $album->load('tracks.artist', 'artist')
        );
    }

    public function destroy(Album $album)
    {
        $album->delete();

        return response()->json([
            'message' => 'Album deleted successfully'
        ]);
    }
}
