<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackPlay extends Model
{
    protected $fillable = [
        'user_id',
        'track_id',
        'played_at'
    ];
}
