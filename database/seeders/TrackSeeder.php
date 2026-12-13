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
        ['title' => '1 seul coin de canard', 'artist' => 'Jonathon Jongsma', 'music' => 'musics/canard-coin.mp3', 'image' => 'images/canard.svg'],
        ['title' => 'Coin coin, le concert', 'artist' => 'Jonathon Jongsma', 'music' => 'musics/canard-concert.mp3', 'image' => 'images/canard.svg'],
        ['title' => 'Relaxation profonde (8h)', 'artist' => 'Golmore', 'music' => 'musics/rickroll-fr.mp3', 'image' => 'images/piege.svg'],
        ['title' => 'Canard de studio', 'artist' => 'Alacave62', 'music' => 'musics/canard-ornitho.mp3', 'image' => 'images/canard.svg'],
        ['title' => 'Canard de bain', 'artist' => 'Dragonhawk12', 'music' => 'musics/canard-bain.mp3', 'image' => 'images/bain.svg'],
        ['title' => 'Titre inédit, ne pas partager', 'artist' => 'Vealhurl', 'music' => 'musics/rickroll-en.mp3', 'image' => 'images/piege.svg'],
        ['title' => 'Oie pas contente', 'artist' => 'Antonio Xeira', 'music' => 'musics/oie.mp3', 'image' => 'images/oie.svg'],
        ['title' => 'Scheming Weasel', 'artist' => 'Kevin MacLeod', 'music' => 'musics/scheming-weasel.mp3', 'image' => 'images/musique.svg'],
        ['title' => 'Podcast : réussir son TD Laravel', 'artist' => 'Zombymario', 'music' => 'musics/rickroll-nl.mp3', 'image' => 'images/piege.svg'],
        ['title' => 'Schmetterling', 'artist' => 'Kevin MacLeod', 'music' => 'musics/schmetterling.mp3', 'image' => 'images/musique.svg'],
        ['uuid' => 'trk-9dc64e28-8781-42a5-b5cb-ce1b3f449957', 'title' => 'ou iia', 'artist' => 'no sé', 'music' => 'user-tracks/ou-iia.mp3', 'image' => 'user-tracks/ou-iia.jpg'],
        ['uuid' => 'trk-01d2adb6-f9ca-480e-a603-dfb4ef511fb1', 'title' => 'chicken', 'artist' => 'scream', 'music' => 'user-tracks/chicken.mp3', 'image' => 'user-tracks/chicken.jpg'],
        ['uuid' => 'trk-46ac1b9f-bb77-48ae-8f12-aa6ae8c87d28', 'title' => 'MJ', 'artist' => 'Michael Jackson', 'music' => 'user-tracks/mj.mp3', 'image' => 'user-tracks/mj.webp'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::TRACKS as $track) {
            $attributes = [
                'title' => $track['title'],
                'artist' => $track['artist'],
                'music' => $this->publish($track['music']),
                'image' => $this->publish($track['image']),
                'display' => true,
            ];

            if (isset($track['uuid'])) {
                Track::query()->updateOrCreate(['uuid' => $track['uuid']], $attributes);

                continue;
            }

            Track::factory()->create($attributes);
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
