<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artist;
use Carbon\Carbon;

class ArtistSeeder extends Seeder
{
    public function run()
    {
        $artists = [
            ['name' => 'Ariana Grande', 'type' => 'artist'],
            ['name' => 'Calvin Harris', 'type' => 'remixer'],
            ['name' => 'The Weeknd', 'type' => 'artist'],
            ['name' => 'Deadmau5', 'type' => 'remixer'],
            ['name' => 'Dua Lipa', 'type' => 'artist'],
        ];

        foreach ($artists as $artist) {
            $artistModel = Artist::create($artist);

            // ساخت دو آلبوم برای هر هنرمند
            for ($i = 1; $i <= 2; $i++) {
                $album = $artistModel->albums()->create([
                    'name' => "Album {$i} of {$artistModel->name}",
                    'release_date' => Carbon::now(),
                    'cover_image' => null,
                ]);

                // هر آلبوم رو به 3 آهنگ وصل کن
                for ($j = 1; $j <= 3; $j++) {
                    $album->tracks()->create([
                        'title' => "Track {$j} of Album {$i}",
                        'type' => 'original',
                        'cover_image' => null,
                        'lyrics' => null,
                        'play_count' => rand(0, 1000),
                        'artist_id' => $artistModel->id, // اینجا artist_id رو اضافه کردیم
                    ]);
                }
            }

            // اضافه کردن دو تک آهنگ برای هر هنرمند
            for ($k = 1; $k <= 2; $k++) {
                $artistModel->tracks()->create([
                    'title' => "Single Track {$k} of {$artistModel->name}",
                    'type' => 'single',
                    'cover_image' => null,
                    'lyrics' => null,
                    'play_count' => rand(0, 1000),
                    'artist_id' => $artistModel->id, // اینجا هم artist_id اضافه شد
                ]);
            }
        }
    }
}
