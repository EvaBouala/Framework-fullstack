<?php

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use Laravel\Fortify\Features;
use Laravel\Jetstream\Jetstream;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
})->skip(function () {
    return ! Features::enabled(Features::registration());
}, 'Registration support is not enabled.');

test('registration screen cannot be rendered if support is disabled', function () {
    $response = $this->get('/register');

    $response->assertStatus(404);
})->skip(function () {
    return Features::enabled(Features::registration());
}, 'Registration support is enabled.');

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature(),
    ]);

    $this->assertAuthenticated();
    expect(User::where('email', 'test@example.com')->sole()->admin)->toBeFalse();
    $response->assertRedirect(route('tracks.index', absolute: false));
})->skip(function () {
    return ! Features::enabled(Features::registration());
}, 'Registration support is not enabled.');

test('users with the professor code register as administrators', function () {
    config(['fortify.admin_registration_code' => 'reusable-professor-code']);

    $response = $this->post('/register', [
        'name' => 'Professor',
        'email' => 'professor@example.com',
        'professor_code' => 'reusable-professor-code',
        'password' => 'password',
        'password_confirmation' => 'password',
        'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature(),
    ]);

    $response->assertRedirect(route('tracks.index', absolute: false));
    expect(User::where('email', 'professor@example.com')->sole()->admin)->toBeTrue();
})->skip(function () {
    return ! Features::enabled(Features::registration());
}, 'Registration support is not enabled.');

test('the professor code can be reused for multiple accounts', function () {
    config(['fortify.admin_registration_code' => 'reusable-professor-code']);
    $createNewUser = app(CreateNewUser::class);
    $attributes = [
        'name' => 'Professor',
        'email' => 'first-professor@example.com',
        'professor_code' => 'reusable-professor-code',
        'password' => 'password',
        'password_confirmation' => 'password',
        'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature(),
    ];

    expect($createNewUser->create($attributes)->admin)->toBeTrue();

    $attributes['email'] = 'second-professor@example.com';

    expect($createNewUser->create($attributes)->admin)->toBeTrue();
});

test('invalid professor codes are rejected', function () {
    config(['fortify.admin_registration_code' => 'reusable-professor-code']);

    $this->post('/register', [
        'name' => 'Invalid Professor',
        'email' => 'invalid-professor@example.com',
        'professor_code' => 'incorrect-code',
        'password' => 'password',
        'password_confirmation' => 'password',
        'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature(),
    ])->assertSessionHasErrors(['professor_code']);

    $this->assertDatabaseMissing('users', ['email' => 'invalid-professor@example.com']);
})->skip(function () {
    return ! Features::enabled(Features::registration());
}, 'Registration support is not enabled.');
