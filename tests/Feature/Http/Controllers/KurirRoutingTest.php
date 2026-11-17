<?php

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
        throw new RuntimeException('Courier routing tests require an isolated SQLite in-memory database.');
    }

    $this->withoutVite();
});

test('guests must log in before accessing courier work', function (string $method, string $uri) {
    $this->call($method, $uri, ['hasil' => 'terkirim'])
        ->assertRedirectToRoute('kurir.login');
})->with([
    'dashboard' => ['GET', '/kurir/dashboard'],
    'task list' => ['GET', '/kurir/tugas'],
    'task detail' => ['GET', '/kurir/tugas/999'],
    'result form' => ['GET', '/kurir/tugas/999/hasil'],
    'save result' => ['POST', '/kurir/tugas/999/hasil'],
    'COD' => ['GET', '/kurir/cod'],
]);

function kurirRoutingFixture(bool $temporary = false): array
{
    $user = User::factory()->create(['peran' => 'kurir', 'wajib_ganti_password' => $temporary]);
    $kurir = Kurir::create([
        'user_id' => $user->id,
        'kode' => 'KUR-UJI',
        'nama' => 'Kurir Uji',
        'telepon' => '081234567890',
        'aktif' => true,
    ]);
    $pelanggan = Pelanggan::create(['nama' => 'Pengirim Uji', 'telepon' => '081234567891', 'alamat' => 'Alamat Pengirim']);
    TarifZona::firstOrCreate(['zona' => 1], ['harga_per_kg' => 8000]);
    $paket = Paket::create([
        'no_resi' => 'PKE-261117-9901',
        'pelanggan_id' => $pelanggan->id,
        'kurir_id' => $kurir->id,
        'tanggal_masuk' => '2026-11-17',
        'penerima_nama' => 'Penerima Uji',
        'penerima_telepon' => '081234567892',
        'penerima_alamat' => 'Alamat Penerima',
        'kota_tujuan' => 'Bandung',
        'zona' => 1,
        'berat_kg' => '1.00',
        'berat_tagih' => 1,
        'layanan' => 'reguler',
        'tarif_per_kg' => 8000,
        'ongkir' => 8000,
        'nilai_cod' => 100000,
        'biaya_cod' => 2000,
        'status' => 'dikirim',
    ]);

    return compact('user', 'kurir', 'paket');
}

$workRoutes = [
    'dashboard' => ['GET', '/kurir/dashboard'],
    'task list' => ['GET', '/kurir/tugas'],
    'task detail' => ['GET', '/kurir/tugas/{paket}'],
    'result form' => ['GET', '/kurir/tugas/{paket}/hasil'],
    'save result' => ['POST', '/kurir/tugas/{paket}/hasil'],
    'COD' => ['GET', '/kurir/cod'],
];

test('staff cannot access courier work', function (string $method, string $uri, string $role) {
    ['paket' => $paket] = kurirRoutingFixture();
    $staff = User::factory()->create(['peran' => $role, 'wajib_ganti_password' => false]);

    $this->actingAs($staff)->call($method, str_replace('{paket}', $paket->id, $uri), ['hasil' => 'terkirim'])
        ->assertForbidden();

    expect($paket->fresh()->status)->toBe('dikirim');
})->with($workRoutes)->with(['admin', 'manajer']);

test('temporary passwords block all courier work without changing a packet', function (string $method, string $uri) {
    ['user' => $user, 'paket' => $paket] = kurirRoutingFixture(true);

    $this->actingAs($user)->call($method, str_replace('{paket}', $paket->id, $uri), ['hasil' => 'terkirim'])
        ->assertRedirectToRoute('kurir.password.edit');

    expect($paket->fresh()->status)->toBe('dikirim');
    expect($paket->riwayat()->count())->toBe(0);
})->with($workRoutes);

test('couriers with changed passwords can open their work pages', function (string $uri) {
    ['user' => $user, 'paket' => $paket] = kurirRoutingFixture();

    $response = $this->actingAs($user)->get(str_replace('{paket}', $paket->id, $uri))->assertOk();
    if ($uri === '/kurir/dashboard') {
        $response->assertViewIs('kurir.tugas.index')->assertSee($paket->no_resi);
    }
})->with(['/kurir/dashboard', '/kurir/tugas', '/kurir/tugas/{paket}', '/kurir/tugas/{paket}/hasil', '/kurir/cod']);

test('couriers can save delivery results through their protected route', function () {
    ['user' => $user, 'paket' => $paket] = kurirRoutingFixture();

    $this->actingAs($user)->post('/kurir/tugas/'.$paket->id.'/hasil', ['hasil' => 'terkirim'])
        ->assertRedirectToRoute('kurir.dashboard');

    expect($paket->fresh()->status)->toBe('terkirim');
    expect($paket->riwayat()->count())->toBe(1);
    $this->get('/kurir/cod')->assertOk()->assertSee($paket->no_resi);
});

test('couriers cannot access another couriers task', function (string $method, string $suffix) {
    ['paket' => $paket] = kurirRoutingFixture();
    $other = User::factory()->create(['peran' => 'kurir', 'wajib_ganti_password' => false]);
    Kurir::create(['user_id' => $other->id, 'kode' => 'KUR-LAIN', 'nama' => 'Kurir Lain', 'telepon' => '081234567893', 'aktif' => true]);

    $this->actingAs($other)->call($method, '/kurir/tugas/'.$paket->id.$suffix, ['hasil' => 'terkirim'])->assertNotFound();

    expect($paket->fresh()->status)->toBe('dikirim');
})->with([['GET', ''], ['GET', '/hasil'], ['POST', '/hasil']]);

test('courier accounts without profiles cannot access work', function (string $uri) {
    $user = User::factory()->create(['peran' => 'kurir', 'wajib_ganti_password' => false]);

    $this->actingAs($user)->get($uri)->assertForbidden();
})->with(['/kurir/tugas', '/kurir/cod']);

test('temporary password form remains accessible and changing it unlocks work', function () {
    ['user' => $user] = kurirRoutingFixture(true);

    $this->actingAs($user)->get('/kurir/ganti-password')->assertOk();
    $this->patch('/kurir/ganti-password', [
        'current_password' => 'password123',
        'password' => 'KurirBaru123!',
        'password_confirmation' => 'KurirBaru123!',
    ])->assertRedirectToRoute('kurir.dashboard');

    expect($user->fresh()->wajib_ganti_password)->toBeFalse();
    $this->get('/kurir/tugas')->assertOk();
});

test('couriers can log out while required to change their password', function () {
    ['user' => $user] = kurirRoutingFixture(true);

    $this->actingAs($user)->post('/logout')->assertRedirectToRoute('kurir.login');
    $this->assertGuest();
});
