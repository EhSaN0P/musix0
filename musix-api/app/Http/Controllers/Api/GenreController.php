<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\GenreResource;
use App\Models\Genre;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GenreController extends Controller
{
    public function index()
    {
        return GenreResource::collection(
            Genre::withCount('tracks')->latest()->get()
        );
    }

    public function show($id)
    {
        $genre = Genre::with('tracks.artist')->findOrFail($id);

        return new GenreResource($genre);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        // slug فقط برای ذخیره (دیگه route نیست)
        $validated['slug'] = Str::slug($validated['name']);

        $genre = Genre::create($validated);

        return response()->json([
            'message' => 'Genre created successfully',
            'genre' => new GenreResource($genre),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $genre = Genre::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        if ($validated['name'] !== $genre->name) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $genre->update($validated);

        return new GenreResource($genre);
    }

    public function destroy($id)
    {
        $genre = Genre::findOrFail($id);

        $genre->delete();

        return response()->json([
            'message' => 'Genre deleted successfully'
        ]);
    }
}
