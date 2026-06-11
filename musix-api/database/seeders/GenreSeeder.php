<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Pop',
            'Rock',
            'Hip-Hop',
            'Electronic',
            'Classical',
            'Jazz',
            'Party',
            'Chill',
        ];

        foreach ($genres as $genre) {
            Genre::updateOrCreate([
                'slug' => str()->slug($genre),
            ], [
                'name' => $genre,
            ]);
        }
    }
}
