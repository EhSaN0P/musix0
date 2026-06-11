<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    protected $fillable = [
        'artist_id',
        'album_id',
        'title',
        'type',
        'cover_image',
        'audio_file',
        'lyrics',
        'play_count',
        'slug',
    ];

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function album()
    {
        return $this->belongsTo(Album::class);
    }


    public function playlists()
    {
        return $this->belongsToMany(
            Playlist::class,
            'playlist_track'
        );
    }


    public function favoritedBy()
    {
        return $this->belongsToMany(
            User::class,
            'favorite_tracks'
        );
    }

    public function plays()
    {
        return $this->hasMany(
            TrackPlay::class
        );
    }

    public function genres()
    {
        return $this->belongsToMany(
            Genre::class,
            'genre_track'
        );
    }

}
