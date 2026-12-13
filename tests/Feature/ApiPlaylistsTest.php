<?php

use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Str;

test('authenticated users receive their playlists with their tracks as json', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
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

    $this->actingAs($user)
        ->getJson('/api/playlists')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.uuid', $playlist->uuid)
        ->assertJsonPath('0.title', 'My playlist')
        ->assertJsonPath('0.tracks.0.uuid', $track->uuid)
        ->assertJsonPath('0.tracks.0.title', 'My track');
});

test('guests cannot access playlists through the api', function () {
    $this->getJson('/api/playlists')
        ->assertUnauthorized();
});

test('authenticated first-party users can open the playlists api in a browser', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect();

    $this->withHeader('Referer', 'http://127.0.0.1:8000/')
        ->get('/api/playlists')
        ->assertOk()
        ->assertJson([]);
});
