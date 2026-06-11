<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlbumResource;
use App\Http\Resources\ArtistResource;
use App\Http\Resources\PlaylistResource;
use App\Http\Resources\TrackResource;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q', '');

        if (strlen($q) < 2) {
            return response()->json(['error' => 'Query too short'], 422);
        }

        return [
            'tracks' => TrackResource::collection(
                Track::with('artist', 'album')
                    ->where('type', 'original')
                    ->where(fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('slug', 'like', "%{$q}%"))
                    ->take(10)
                    ->get()
            ),
            'remixes' => TrackResource::collection(
                Track::with('artist', 'album')
                    ->where('type', 'remix')
                    ->where(fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('slug', 'like', "%{$q}%"))
                    ->take(10)
                    ->get()
            ),
            'artists' => ArtistResource::collection(
                Artist::where('type', 'artist')
                    ->where(fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('slug', 'like', "%{$q}%"))
                    ->take(10)
                    ->get()
            ),
            'albums' => AlbumResource::collection(
                Album::with('artist')
                    ->where(fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('slug', 'like', "%{$q}%"))
                    ->take(10)
                    ->get()
            ),
            'playlists' => PlaylistResource::collection(
                Playlist::where('is_public', true)
                    ->where(fn ($query) => $query->where('title', 'like', "%{$q}%")->orWhere('slug', 'like', "%{$q}%"))
                    ->take(10)
                    ->get()
            ),
        ];
    }
}
