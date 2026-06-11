<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'avatar', 'bio'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable,HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'avatar',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function playlists()
    {
        return $this->hasMany(Playlist::class);
    }

    public function favoritePlaylists()
    {
        return $this->belongsToMany(
            Playlist::class,
            'favorite_playlists'
        );
    }
    public function followedArtists()
    {
        return $this->belongsToMany(
            Artist::class,
            'user_follows_artist'
        );
    }
    protected $appends = ['avatar_url'];

    public function getAvatarUrlAttribute()
    {
        if (!$this->avatar) {
            return null;
        }

        return str_starts_with($this->avatar, 'http')
            ? $this->avatar
            : asset('storage/' . ltrim($this->avatar, '/'));
    }

    // Artist
    public function followers()
    {
        return $this->belongsToMany(
            User::class,
            'user_follows_artist'
        );
    }


    public function favoriteTracks()
    {
        return $this->belongsToMany(
            Track::class,
            'favorite_tracks'
        )->where('tracks.type','original');
    }
    public function favoriteRemixes()
    {
        return $this->belongsToMany(
            Track::class,
            'favorite_tracks'
        )->where('tracks.type','remix');
    }

    public function favoriteArtists()
    {
        return $this->belongsToMany(
            Artist::class,
            'favorite_artists'
        )->where('artists.type','artist');
    }

    public function favoriteAlbums()
    {
        return $this->belongsToMany(
            Album::class,
            'favorite_albums'
        );
    }
    public function favoriteRemixers()
    {
        return $this->belongsToMany(
            Artist::class,
            'favorite_artists'
        )->where('artists.type','remixer');
    }


    public function playedTracks()
    {
        return $this->belongsToMany(
            Track::class,
            'track_plays'
        )->withPivot('played_at');
    }

    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        return $this->hasRole('admin');
    }
}
