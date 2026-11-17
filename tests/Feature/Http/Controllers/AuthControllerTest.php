<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
        throw new RuntimeException('Authentication tests require an isolated SQLite in-memory database.');
    }

    $this->withoutVite();
});

test('staff login uses the role dispatcher instead of the previously requested admin page', function (string $peran) {
    $user = User::factory()->create(['peran' => $peran]);
    $this->withSession(['url.intended' => route('admin.dashboard')]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertRedirectToRoute('dashboard')
        ->assertSessionMissing('url.intended');
    $this->assertAuthenticatedAs($user);
})->with(['Admin' => 'admin', 'Manajer' => 'manajer']);

test('the dashboard dispatcher directs admins to their dashboard', function () {
    $user = User::factory()->create(['peran' => 'admin']);

    $this->actingAs($user)->get('/dashboard')
        ->assertRedirectToRoute('admin.dashboard');
    $this->get('/admin/dashboard')->assertOk()->assertViewIs('admin.dashboard');
});

test('the dashboard dispatcher directs managers to their own dashboard', function () {
    $user = User::factory()->create(['peran' => 'manajer']);

    $this->actingAs($user)->get('/dashboard')
        ->assertRedirectToRoute('manajer.dashboard');
    $this->get('/manajer/dashboard')->assertOk()->assertDontSee('Menu Admin');
});

test('non-admin staff cannot open the admin dashboard', function (string $peran) {
    $user = User::factory()->create(['peran' => $peran]);

    $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
})->with(['Manajer' => 'manajer', 'Kurir' => 'kurir']);

test('the dashboard dispatcher sends couriers to their own area', function (bool $temporary, string $route) {
    $user = User::factory()->create(['peran' => 'kurir', 'wajib_ganti_password' => $temporary]);

    $this->actingAs($user)->get('/dashboard')->assertRedirectToRoute($route);
    $this->get('/admin/dashboard')->assertForbidden();
})->with([
    'temporary password' => [true, 'kurir.password.edit'],
    'changed password' => [false, 'kurir.dashboard'],
]);

test('courier credentials cannot be used for staff login', function () {
    $user = User::factory()->create(['peran' => 'kurir']);

    $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ])->assertRedirect('/login')
        ->assertSessionHasErrors(['email' => 'Email atau password salah.']);

    $this->assertGuest();
});

test('incorrect passwords are rejected without flashing the password', function () {
    $user = User::factory()->create();

    $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertRedirect('/login')
        ->assertSessionHasErrors(['email' => 'Email atau password salah.'])
        ->assertSessionHasInput('email', $user->email)
        ->assertSessionMissingInput('password');

    $this->assertGuest();
});

test('missing login credentials are rejected', function () {
    $this->from('/login')->post('/login', [])
        ->assertRedirect('/login')
        ->assertSessionHasErrors(['email', 'password']);

    $this->assertGuest();
});

test('guests must log in before opening staff pages', function (string $path) {
    $this->get($path)->assertRedirectToRoute('login');
})->with(['/dashboard', '/admin/dashboard']);

test('a logged-in user must log out before changing accounts', function () {
    $admin = User::factory()->create(['peran' => 'admin']);
    $manajer = User::factory()->create(['peran' => 'manajer']);

    $this->actingAs($admin)->post('/login', [
        'email' => $manajer->email,
        'password' => 'password123',
    ])->assertRedirectToRoute('dashboard');

    $this->assertAuthenticatedAs($admin);
});

test('logging out clears authentication and session data', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->withSession(['url.intended' => route('admin.dashboard')]);
    $oldToken = session()->token();

    $this->post('/logout')->assertRedirectToRoute('login')
        ->assertSessionMissing('url.intended');

    $this->assertGuest();
    expect(session()->token())->toBeString()->not->toBe($oldToken);
    $this->get('/admin/dashboard')->assertRedirectToRoute('login');
});
