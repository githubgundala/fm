<?php

use App\Models\User;
use Filament\Auth\Pages\Login;

use function Pest\Livewire\livewire;

test('guests can view the login page', function () {
    $this->get('/login')->assertOk();
});

test('a user can log in with email and password', function () {
    $user = User::factory()->create([
        'email' => 'web@example.com',
        'password' => 'password',
    ]);

    livewire(Login::class)
        ->fillForm([
            'email' => 'web@example.com',
            'password' => 'password',
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertRedirect('/');

    $this->assertAuthenticatedAs($user);
});

test('web login rejects a wrong password', function () {
    User::factory()->create([
        'email' => 'web@example.com',
        'password' => 'password',
    ]);

    livewire(Login::class)
        ->fillForm([
            'email' => 'web@example.com',
            'password' => 'salah',
        ])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});

test('an authenticated user can log out', function () {
    $this->actingAs(User::factory()->create());

    $this->post('/logout')->assertRedirect('/login');

    $this->assertGuest();
});
