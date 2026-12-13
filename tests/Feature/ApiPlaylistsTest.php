<?php

use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Str;

test('a valid api key returns its users playlists with their tracks as json', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $plainKey = Str::random(64);
    $apiKey = $user->apiKeys()->create([
        'uuid' => (string) Str::uuid(),
        'name' => 'Test key',
        'key' => 'sha256:'.hash('sha256', $plainKey),
    ]);
    $playlist = $user->playlists()->create([
        'uuid' => (string) Str::uuid(),
        'title' => 'My playlist',
    ]);
    $track = Track::factory()->create(['title' => 'My track']);
    $playlist->tracks()->attach($track);

    $otherUser->playlists()->create([
        'uuid' => (string) Str::uuid(),
        'title' => 'Another user playlist',
    ]);

    $this->getJson('/api/playlists', ['x-api-key' => $plainKey])
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.uuid', $playlist->uuid)
        ->assertJsonPath('0.title', 'My playlist')
        ->assertJsonPath('0.tracks.0.uuid', $track->uuid)
        ->assertJsonPath('0.tracks.0.title', 'My track');
});

test('requests without an api key cannot access playlists', function () {
    $this->getJson('/api/playlists')
        ->assertUnauthorized();
});

test('requests with an invalid api key cannot access playlists', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->getJson('/api/playlists', ['x-api-key' => 'invalid-key'])
        ->assertUnauthorized();
});
