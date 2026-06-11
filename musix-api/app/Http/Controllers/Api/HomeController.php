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

class HomeController extends Controller
{
    public function index()
    {
        return [
            'user' => auth('sanctum')->check()
                ? auth()->user()
                : null,
            'popular_tracks' => TrackResource::collection(
                Track::with('artist')->where('type', 'original')->orderByDesc('play_count')->take(10)->get()
            ),
            'popular_artists' => ArtistResource::collection(
                Artist::where('type', 'artist')->withCount('tracks')->orderByDesc('tracks_count')->take(10)->get()
            ),
            'new_releases' => TrackResource::collection(
                Track::with('artist')->where('type', 'original')->latest()->take(10)->get()
            ),
            'featured_playlists' => PlaylistResource::collection(
                Playlist::with('tracks', 'user')->where('is_public', true)->latest()->take(10)->get()
            ),
            'latest_albums' => AlbumResource::collection(
                Album::with('artist')->latest()->take(10)->get()
            ),
            'remixers' => ArtistResource::collection(
                Artist::where('type', 'remixer')->withCount('tracks')->take(10)->get()
            ),
            'recently_played' => auth('sanctum')->check()
                ? TrackResource::collection(
                    auth()->user()->playedTracks()->with('artist')->latest('track_plays.played_at')->take(10)->get()
                )
                : [],
        ];
    }
}
