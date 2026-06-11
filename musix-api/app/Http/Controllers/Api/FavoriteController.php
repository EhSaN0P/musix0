<?php

namespace App\Http\Controllers\Api;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Playlist;
use App\Models\Track;
use App\Http\Controllers\Controller;

class FavoriteController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return response()->json([
            'artists' => $user->favoriteArtists()->get(),

            'tracks' => $user->favoriteTracks()->get(),

            'remixes' => $user->favoriteRemixes()->get(),

            'remixers' => $user->favoriteRemixers()->get(),

            'playlists' => $user->favoritePlaylists()->get(),

            'albums' => $user->favoriteAlbums()->get(),
        ]);
    }

    public function toggleAlbum(    Album $album)
    {
        $user = auth()->user();

        $exists = $user->favoriteAlbums()
            ->where('album_id', $album->id)
            ->exists();

        if ($exists) {
            $user->favoriteAlbums()->detach($album->id);
            return response()->json(['favorited' => false]);
        }

        // جلوگیری از duplicate
        $user->favoriteAlbums()->syncWithoutDetaching([$album->id]);

        return response()->json(['favorited' => true]);
    }


    public function checkPlaylist(Playlist $playlist)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['favorited' => false]);
        }

        $exists = $user->favoritePlaylists()
            ->where('playlist_id', $playlist->id)
            ->exists();

        return response()->json([
            'favorited' => $exists
        ]);
    }


    public function togglePlaylist(Playlist $playlist)
    {
        $user = auth()->user();

        $exists = $user->favoritePlaylists()
            ->where('playlist_id', $playlist->id)
            ->exists();

        if ($exists) {
            $user->favoritePlaylists()->detach($playlist->id);

            return response()->json(['favorited' => false]);
        }

        $user->favoritePlaylists()->attach($playlist->id);

        return response()->json(['favorited' => true]);
    }

    public function checkAlbum(Album $album)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['favorited' => false]);
        }

        $exists = $user->favoriteAlbums()
            ->where('album_id', $album->id)
            ->exists();

        return response()->json([
            'favorited' => $exists
        ]);
    }

    public function checkTrack(Track $track)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'favorited' => false
            ]);
        }

        $exists = $user->favoriteTracks()
            ->where('track_id', $track->id)
            ->exists();

        return response()->json([
            'favorited' => $exists
        ]);
    }
  public function checkRemix(Track $track)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'favorited' => false
            ]);
        }

        $exists = $user->favoriteRemixes()
            ->where('track_id', $track->id)
            ->exists();

        return response()->json([
            'favorited' => $exists
        ]);
    }

    public function checkArtist(Artist $artist)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['favorited' => false]);
        }

        $exists = $user->favoriteArtists()
            ->where('artist_id', $artist->id)
            ->exists();

        return response()->json([
            'favorited' => $exists
        ]);
    }
    public function toggleArtist(Artist $artist)
    {
        $user = auth()->user();

        $exists = $user->favoriteArtists()
            ->where('artist_id', $artist->id)
            ->exists();

        if ($exists) {
            $user->favoriteArtists()->detach($artist->id);

            return response()->json(['favorited' => false]);
        }

        $user->favoriteArtists()->attach($artist->id);

        return response()->json(['favorited' => true]);
    }
    public function checkRemixer(Artist $remixer)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['favorited' => false]);
        }

        $exists = $user->favoriteRemixers()
            ->where('artist_id', $remixer->id)
            ->exists();

        return response()->json([
            'favorited' => $exists
        ]);
    }



    public function toggleTrack(Track $track)
    {
        $user = auth()->user();

        $exists = $user->favoriteTracks()
            ->where('track_id', $track->id)
            ->exists();

        if ($exists) {
            $user->favoriteTracks()->detach($track->id);

            return response()->json([
                'favorited' => false,
            ]);
        }

        $user->favoriteTracks()->attach($track->id);

        return response()->json([
            'favorited' => true,
        ]);
    }


    public function toggleRemix(Track $track)
    {
        if ($track->type !== 'remix') {
            abort(404);
        }

        $user = auth()->user();

        $exists = $user->favoriteRemixes()
            ->where('track_id', $track->id)
            ->exists();

        if ($exists) {
            $user->favoriteRemixes()->detach($track->id);

            return response()->json([
                'favorited' => false,
            ]);
        }

        $user->favoriteRemixes()->attach($track->id);

        return response()->json([
            'favorited' => true,
        ]);
    }


    public function toggleRemixer(Artist $remixer)
    {
        $user = auth()->user();

        $exists = $user->favoriteRemixers()
            ->where('artist_id', $remixer->id)
            ->exists();

        if ($exists) {
            $user->favoriteRemixers()->detach($remixer->id);

            return response()->json(['favorited' => false]);
        }

        $user->favoriteRemixers()->attach($remixer->id);

        return response()->json(['favorited' => true]);
    }





}
