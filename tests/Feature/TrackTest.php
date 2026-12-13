<?php

use App\Models\Track;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;

test('home page lists only displayed tracks', function () {
    $displayedTrack = Track::factory()->create(['display' => true]);
    Track::factory()->create(['display' => false]);

    $response = $this->get(route('tracks.index'));

    $response->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
        ->component('Tracks/Index')
        ->has('tracks', 1)
        ->where('tracks.0.uuid', $displayedTrack->uuid)
    );
});

test('admin can see hidden tracks in the catalogue', function () {
    $admin = User::factory()->create(['admin' => true]);
    Track::factory()->create(['display' => true]);
    Track::factory()->create(['display' => false]);

    $this->actingAs($admin)
        ->get(route('tracks.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Tracks/Index')
            ->where('isAdmin', true)
            ->has('tracks', 2)
        );
});

test('guests are redirected to login when deleting a track', function () {
    $track = Track::factory()->create();

    $response = $this->delete(route('tracks.destroy', $track));

    $response->assertRedirect(route('login'));
    $this->assertModelExists($track);
});

test('non admin users get a 403 on track management', function (string $method, string $routeName) {
    $track = Track::factory()->create(['title' => 'Original']);
    $parameters = in_array($routeName, ['tracks.create', 'tracks.store']) ? [] : $track;

    $response = $this->actingAs(User::factory()->create())
        ->call($method, route($routeName, $parameters), ['title' => 'Changed', 'artist' => 'Someone']);

    $response->assertForbidden();
    $this->assertDatabaseCount('tracks', 1);
    $this->assertDatabaseHas('tracks', ['id' => $track->id, 'title' => 'Original']);
})->with([
    'create' => ['GET', 'tracks.create'],
    'store' => ['POST', 'tracks.store'],
    'edit' => ['GET', 'tracks.edit'],
    'update' => ['PUT', 'tracks.update'],
    'destroy' => ['DELETE', 'tracks.destroy'],
]);

test('admin can create a track with its files', function () {
    Storage::fake();
    $admin = User::factory()->create(['admin' => true]);

    $response = $this->actingAs($admin)->post(route('tracks.store'), [
        'title' => 'Coin coin',
        'artist' => 'Le canard',
        'music' => UploadedFile::fake()->create('coin.mp3', 100, 'audio/mpeg'),
        'image' => UploadedFile::fake()->image('canard.jpg'),
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect(route('tracks.index'));
    $track = Track::sole();
    expect($track->title)->toBe('Coin coin')
        ->and($track->artist)->toBe('Le canard');
    Storage::assertExists([$track->music, $track->image]);
});

test('track creation is rejected when fields are missing', function () {
    $admin = User::factory()->create(['admin' => true]);

    $response = $this->actingAs($admin)->post(route('tracks.store'), []);

    $response->assertSessionHasErrors(['title', 'artist', 'music', 'image']);
    $this->assertDatabaseEmpty('tracks');
});

test('track creation is rejected when the music is not an audio file', function () {
    Storage::fake();
    $admin = User::factory()->create(['admin' => true]);

    $response = $this->actingAs($admin)->post(route('tracks.store'), [
        'title' => 'Coin coin',
        'artist' => 'Le canard',
        'music' => UploadedFile::fake()->create('coin.pdf', 100, 'application/pdf'),
        'image' => UploadedFile::fake()->image('canard.jpg'),
    ]);

    $response->assertSessionHasErrors(['music']);
    $this->assertDatabaseEmpty('tracks');
});

test('admin can update a track', function () {
    $admin = User::factory()->create(['admin' => true]);
    $track = Track::factory()->create();

    $response = $this->actingAs($admin)->put(route('tracks.update', $track), [
        'title' => 'Nouveau titre',
        'artist' => 'Nouvel artiste',
    ]);

    $response->assertRedirect(route('tracks.index'));
    $this->assertDatabaseHas('tracks', [
        'id' => $track->id,
        'title' => 'Nouveau titre',
        'artist' => 'Nouvel artiste',
    ]);
});

test('admin can delete a track', function () {
    $admin = User::factory()->create(['admin' => true]);
    $track = Track::factory()->create();

    $response = $this->actingAs($admin)
        ->from(route('tracks.index'))
        ->delete(route('tracks.destroy', $track));

    $response->assertRedirect(route('tracks.index'));
    $this->assertModelMissing($track);
});
