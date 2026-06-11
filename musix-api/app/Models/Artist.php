<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $fillable = [
        'name',
        'type',
        'image',
        'bio',
        'instagram',
        'youtube',
        'spotify',
        'followers_count',
        'id',
    ];

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    public function tracks()
    {
        return $this->hasMany(Track::class);
    }



    // Artist
    public function followers()
    {
        return $this->belongsToMany(
            User::class,
            'user_follows_artist'
        );
    }





}
