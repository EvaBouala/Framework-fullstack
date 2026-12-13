<?php

use App\Models\ApiKey;
use App\Models\User;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia;

test('authenticated users can create rename and delete their api keys', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('ApiKeys/Index')
            ->has('apiKeys', 0)
        );

    $this->get(route('api-keys.create'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('ApiKeys/Create')
        );

    $this->post(route('api-keys.store'), ['name' => 'Application'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('api-keys.index'))
        ->assertSessionHas('newApiKey');

    $apiKey = ApiKey::sole();
    $plainKey = session('newApiKey');

    expect($apiKey->user_id)->toBe($user->id)
        ->and($apiKey->name)->toBe('Application')
        ->and($apiKey->uuid)->not->toBeEmpty()
        ->and($apiKey->key)->toBe('sha256:'.hash('sha256', $plainKey))
        ->and($apiKey->key)->not->toBe($plainKey);

    $this->get(route('api-keys.index'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('ApiKeys/Index')
            ->where('newApiKey', $plainKey)
            ->missing('apiKeys.0.key')
        );

    $this->get(route('api-keys.index'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('ApiKeys/Index')
            ->where('newApiKey', null)
        );

    $this->get(route('api-keys.edit', $apiKey))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('ApiKeys/Edit')
            ->where('apiKey.uuid', $apiKey->uuid)
        );

    $this->put(route('api-keys.update', $apiKey), ['name' => 'Updated application'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('api-keys.index'));

    expect($apiKey->fresh()->name)->toBe('Updated application');

    $this->delete(route('api-keys.destroy', $apiKey))
        ->assertRedirect(route('api-keys.index'));

    $this->assertModelMissing($apiKey);
});

test('api keys are only visible and manageable by their owner', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $apiKey = $owner->apiKeys()->create([
        'uuid' => (string) Str::uuid(),
        'name' => 'Private key',
        'key' => 'sha256:'.hash('sha256', Str::random(64)),
    ]);

    $this->actingAs($otherUser)
        ->get(route('api-keys.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('ApiKeys/Index')
            ->has('apiKeys', 0)
        );

    $this->put(route('api-keys.update', $apiKey), ['name' => 'Changed'])
        ->assertNotFound();

    $this->delete(route('api-keys.destroy', $apiKey))
        ->assertNotFound();

    $this->assertModelExists($apiKey);
});

test('guests cannot manage api keys', function () {
    $this->get(route('api-keys.index'))
        ->assertRedirect(route('login'));
});

test('api key creation requires a title', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('api-keys.store'), ['name' => ''])
        ->assertSessionHasErrors(['name']);

    $this->assertDatabaseEmpty('api_keys');
});
