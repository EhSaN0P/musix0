<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\TrackResource;
use App\Models\Track;
use App\Models\TrackPlay;
use App\Http\Controllers\Controller;

class TrackPlayController extends Controller
{
    public function store(Track $track)
    {
        TrackPlay::create([
            'user_id' => auth()->id(),
            'track_id' => $track->id,
            'played_at' => now(),
        ]);

        $track->increment('play_count');

        return [
            'success' => true
        ];
    }

    public function recent()
    {
        $trackIds = TrackPlay::query()
            ->where('user_id', auth()->id())
            ->latest('played_at')
            ->take(20)
            ->pluck('track_id');

        return TrackResource::collection(
            Track::with('artist', 'album')->whereIn('id', $trackIds)->get()
        );
    }
}
