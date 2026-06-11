<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Track;
use App\Models\Playlist;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PlaylistSeeder extends Seeder
{
    public function run(): void
    {
        $tracks = Track::all();

        if ($tracks->isEmpty()) {
            return;
        }

        $admin = User::first();

        Playlist::create([
            'user_id' => $admin->id,
            'title' => 'Top Hits 2026',
            'description' => 'Most popular tracks this year',
            'is_public' => true,
        ])->tracks()->attach(
            $tracks->random(min(8, $tracks->count()))->pluck('id')
        );

        Playlist::create([
            'user_id' => $admin->id,
            'title' => 'Late Night Vibes',
            'description' => 'Chill tracks for midnight',
            'is_public' => true,
        ])->tracks()->attach(
            $tracks->random(min(8, $tracks->count()))->pluck('id')
        );

        Playlist::create([
            'user_id' => $admin->id,
            'title' => 'Workout Mix',
            'description' => 'Energy boost playlist',
            'is_public' => true,
        ])->tracks()->attach(
            $tracks->random(min(8, $tracks->count()))->pluck('id')
        );

        foreach (User::take(3)->get() as $user) {

            Playlist::create([
                'user_id' => $user->id,
                'title' => "{$user->name}'s Favorites",
                'description' => 'My favorite songs',
                'is_public' => false,
            ])->tracks()->attach(
                $tracks->random(min(5, $tracks->count()))->pluck('id')
            );
        }
    }
}
