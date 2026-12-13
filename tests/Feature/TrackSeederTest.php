<?php

use App\Models\Track;
use Database\Seeders\TrackSeeder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

test('track seeder includes the local tracks and publishes their media once', function () {
    Storage::fake('public');

    $this->seed(TrackSeeder::class);
    $this->seed(TrackSeeder::class);

    expect(Track::where('title', 'ou iia')->count())->toBe(1)
        ->and(Track::where('title', 'chicken')->count())->toBe(1)
        ->and(Track::where('title', 'MJ')->count())->toBe(1);

    /** @var FilesystemAdapter $disk */
    $disk = Storage::disk('public');

    $disk->assertExists([
        'tracks/seed/user-tracks/ou-iia.mp3',
        'tracks/seed/user-tracks/ou-iia.jpg',
        'tracks/seed/user-tracks/chicken.mp3',
        'tracks/seed/user-tracks/chicken.jpg',
        'tracks/seed/user-tracks/mj.mp3',
        'tracks/seed/user-tracks/mj.webp',
    ]);
});
