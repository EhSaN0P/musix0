<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'id',

    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function tracks()
    {
        return $this->belongsToMany(
            Track::class,
            'genre_track'
        );
    }
}
