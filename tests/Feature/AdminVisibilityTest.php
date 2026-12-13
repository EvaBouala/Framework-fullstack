<?php

use App\Models\ApiKey;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia;

test('admin can view every playlist and its owner and tracks', function () {
    $admin = User::factory()->create(['admin' => true]);
    $owner = User::factory()->create(['name' => 'Playlist Owner']);
    $track = Track::factory()->create([
        'display' => true,
        'title' => 'Visible song',
        'artist' => 'Artist',
    ]);
    $playlist = Playlist::create([
        'uuid' => 'ply-'.Str::uuid(),
        'user_id' => $owner->id,
        'title' => 'Owner playlist',
    ]);
    $playlist->tracks()->attach($track);

    $this->actingAs($admin)
        ->get(route('playlists.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Playlists/Index')
            ->where('isAdmin', true)
            ->has('playlists', 1)
            ->where('playlists.0.user.name', 'Playlist Owner')
            ->where('playlists.0.tracks.0.title', 'Visible song')
        );
});

test('non-admin users only see their own playlists', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    foreach ([$user, $otherUser] as $owner) {
        Playlist::create([
            'uuid' => 'ply-'.Str::uuid(),
            'user_id' => $owner->id,
            'title' => 'Playlist for '.$owner->id,
        ]);
    }

    $this->actingAs($user)
        ->get(route('playlists.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Playlists/Index')
            ->where('isAdmin', false)
            ->has('playlists', 1)
            ->where('playlists.0.user_id', $user->id)
        );
});

test('admin can view all api key metadata but cannot see or manage other users keys', function () {
    $admin = User::factory()->create(['admin' => true]);
    $owner = User::factory()->create(['name' => 'Key Owner']);
    $apiKey = $owner->apiKeys()->create([
        'uuid' => (string) Str::uuid(),
        'name' => 'Owner application',
        'key' => 'sha256:'.hash('sha256', Str::random(64)),
    ]);

    $this->actingAs($admin)
        ->get(route('api-keys.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('ApiKeys/Index')
            ->where('isAdmin', true)
            ->has('apiKeys', 1)
            ->where('apiKeys.0.user.name', 'Key Owner')
            ->missing('apiKeys.0.key')
        );

    $this->put(route('api-keys.update', $apiKey), ['name' => 'Changed'])
        ->assertNotFound();
    $this->delete(route('api-keys.destroy', $apiKey))
        ->assertNotFound();

    $this->assertModelExists($apiKey);
});

test('admin cannot edit or delete another users playlist', function () {
    $admin = User::factory()->create(['admin' => true]);
    $owner = User::factory()->create();
    $track = Track::factory()->create(['display' => true]);
    $playlist = Playlist::create([
        'uuid' => 'ply-'.Str::uuid(),
        'user_id' => $owner->id,
        'title' => 'Owner playlist',
    ]);
    $playlist->tracks()->attach($track);

    $this->actingAs($admin)
        ->get(route('playlists.edit', $playlist))
        ->assertNotFound();
    $this->put(route('playlists.update', $playlist), [
        'title' => 'Changed',
        'tracks' => [$track->uuid],
    ])->assertNotFound();
    $this->delete(route('playlists.destroy', $playlist))
        ->assertNotFound();

    $this->assertModelExists($playlist);
});
