<?php

namespace Database\Seeders;

use App\Models\Track;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class TrackSeeder extends Seeder
{
    /**
     * Sounds shipped in database/seeders/files (licenses in CREDITS.txt).
     *
     * @var array<int, array{title: string, artist: string, music: string, image: string}>
     */
    private const TRACKS = [
        ['title' => '1 seul coin de canard', 'artist' => 'Jonathon Jongsma', 'music' => 'canard-coin', 'image' => 'canard'],
        ['title' => 'Coin coin, le concert', 'artist' => 'Jonathon Jongsma', 'music' => 'canard-concert', 'image' => 'canard'],
        ['title' => 'Relaxation profonde (8h)', 'artist' => 'Golmore', 'music' => 'rickroll-fr', 'image' => 'piege'],
        ['title' => 'Canard de studio', 'artist' => 'Alacave62', 'music' => 'canard-ornitho', 'image' => 'canard'],
        ['title' => 'Canard de bain', 'artist' => 'Dragonhawk12', 'music' => 'canard-bain', 'image' => 'bain'],
        ['title' => 'Titre inédit, ne pas partager', 'artist' => 'Vealhurl', 'music' => 'rickroll-en', 'image' => 'piege'],
        ['title' => 'Oie pas contente', 'artist' => 'Antonio Xeira', 'music' => 'oie', 'image' => 'oie'],
        ['title' => 'Scheming Weasel', 'artist' => 'Kevin MacLeod', 'music' => 'scheming-weasel', 'image' => 'musique'],
        ['title' => 'Podcast : réussir son TD Laravel', 'artist' => 'Zombymario', 'music' => 'rickroll-nl', 'image' => 'piege'],
        ['title' => 'Schmetterling', 'artist' => 'Kevin MacLeod', 'music' => 'schmetterling', 'image' => 'musique'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::TRACKS as $track) {
            Track::factory()->create([
                'title' => $track['title'],
                'artist' => $track['artist'],
                'music' => $this->publish('musics/'.$track['music'].'.mp3'),
                'image' => $this->publish('images/'.$track['image'].'.svg'),
                'display' => true,
            ]);
        }
    }

    /**
     * Copy a shipped file to the public disk and return its path.
     */
    private function publish(string $file): string
    {
        $path = 'tracks/seed/'.$file;

        Storage::disk('public')->put($path, file_get_contents(database_path('seeders/files/'.$file)));

        return $path;
    }
}
