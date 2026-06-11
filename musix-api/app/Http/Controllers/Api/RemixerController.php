<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArtistResource;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RemixerController extends Controller
{
    public function index()
    {
        return ArtistResource::collection(
            Artist::where('type', 'remixer')
                ->withCount('tracks')
                ->latest()
                ->paginate(20)
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|string',
            'bio' => 'nullable|string',
            'instagram' => 'nullable|string',
            'youtube' => 'nullable|string',
            'spotify' => 'nullable|string',
        ]);

        $validated['type'] = 'remixer';

        // فقط اگر ستون slug داری
        $validated['slug'] = Str::slug($validated['name'] . '-' . uniqid());

        $remixer = Artist::create($validated);

        return new ArtistResource(
            $remixer->load('tracks.artist', 'albums.artist')
        );
    }

    public function show(Artist $remixer)
    {
        abort_unless($remixer->type === 'remixer', 404);

        return response()->json([
            'remixer' => new ArtistResource(
                $remixer->load('tracks.artist', 'albums.artist')
            ),
        ]);
    }

    public function update(Request $request, Artist $remixer)
    {
        abort_unless($remixer->type === 'remixer', 404);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'image' => 'sometimes|nullable|string',
            'bio' => 'sometimes|nullable|string',
            'instagram' => 'sometimes|nullable|string',
            'youtube' => 'sometimes|nullable|string',
            'spotify' => 'sometimes|nullable|string',
        ]);

        if (
            isset($validated['name']) &&
            $validated['name'] !== $remixer->name
        ) {
            // فقط اگر ستون slug داری
            $validated['slug'] = Str::slug(
                $validated['name'] . '-' . uniqid()
            );
        }

        $remixer->update($validated);

        return new ArtistResource(
            $remixer->load('tracks.artist', 'albums.artist')
        );
    }

    public function destroy(Artist $remixer)
    {
        abort_unless($remixer->type === 'remixer', 404);

        $remixer->delete();

        return response()->noContent();
    }
}
