<?php

use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
        throw new RuntimeException('Package tests require an isolated SQLite in-memory database.');
    }

    config([
        'app.timezone' => 'Asia/Jakarta',
        'services.pusat_wilayah.url' => 'https://wilayah.test/ekspedisi',
        'services.pusat_wilayah.api_key' => 'test-key',
    ]);
    Http::preventStrayRequests();
    $this->withoutVite();
});

function paketInputFixture(array $overrides = []): array
{
    foreach ([1 => 8000, 2 => 12000, 3 => 20000] as $zona => $harga) {
        TarifZona::firstOrCreate(['zona' => $zona], ['harga_per_kg' => $harga]);
    }

    $pelanggan = Pelanggan::create([
        'nama' => 'Pengirim Uji',
        'telepon' => '081234567890',
        'alamat' => 'Jl. Katapang No. 1',
    ]);

    return array_replace([
        'pelanggan_id' => $pelanggan->id,
        'penerima_nama' => 'Penerima Uji',
        'penerima_telepon' => '081111111111',
        'penerima_alamat' => 'Jl. Tujuan No. 2',
        'kota_tujuan' => 'Bandung',
        'berat_kg' => '1.21',
        'layanan' => 'reguler',
        'nilai_cod' => 0,
    ], $overrides);
}

function paketRecordFixture(array $overrides = []): Paket
{
    return Paket::create(array_replace(paketInputFixture(), [
        'no_resi' => 'PKE-261115-0001',
        'zona' => 1,
        'tanggal_masuk' => '2026-11-15',
        'berat_tagih' => 2,
        'tarif_per_kg' => 8000,
        'ongkir' => 16000,
        'biaya_cod' => 0,
        'status' => 'diterima',
        'jumlah_gagal' => 0,
    ], $overrides));
}

test('zone lookup uses the configured server API and does not disclose its key', function () {
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => Http::response(['kota' => 'Bandung', 'zona' => 1])]);
    $admin = User::factory()->create(['peran' => 'admin']);

    $this->actingAs($admin)->getJson('/admin/paket/cek-zona?kota=Bandung')
        ->assertOk()
        ->assertJsonPath('zona', 1)
        ->assertJsonPath('manual', false)
        ->assertJsonStructure(['zona', 'manual', 'pesan'])
        ->assertDontSee('test-key');

    Http::assertSent(fn ($request) => $request->method() === 'GET'
        && str_starts_with($request->url(), 'https://wilayah.test/ekspedisi/wilayah?')
        && $request['kota'] === 'Bandung'
        && $request->hasHeader('X-API-Key', 'test-key'));
});

test('unusable zone responses allow manual selection without leaking upstream details', function (string $failure) {
    $response = match ($failure) {
        'unknown city' => Http::response(['kota' => 'Atlantis', 'zona' => null]),
        'unauthorized' => Http::response(['error' => 'upstream-private-error'], 401),
        'server error' => Http::response('upstream-private-error', 500),
        'malformed JSON' => Http::response('not-json', 200, ['Content-Type' => 'application/json']),
        'unsupported zone' => Http::response(['zona' => 4]),
        'connection timeout' => Http::failedConnection(),
    };
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => $response]);
    $admin = User::factory()->create(['peran' => 'admin']);

    $this->actingAs($admin)->getJson('/admin/paket/cek-zona?kota=Atlantis')
        ->assertOk()
        ->assertJsonPath('zona', null)
        ->assertJsonPath('manual', true)
        ->assertDontSee('upstream-private-error')
        ->assertDontSee('test-key');
})->with(['unknown city', 'unauthorized', 'server error', 'malformed JSON', 'unsupported zone', 'connection timeout']);

test('zone lookup rejects an empty city before making an external request', function () {
    $admin = User::factory()->create(['peran' => 'admin']);

    $this->actingAs($admin)->getJson('/admin/paket/cek-zona?kota=')
        ->assertUnprocessable()->assertJsonValidationErrors('kota');

    Http::assertNothingSent();
});

test('creating a package uses the API zone and server prices instead of submitted derived values', function () {
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => Http::response(['zona' => 1])]);
    $this->travelTo(Carbon::parse('2026-11-15 09:30:00', 'Asia/Jakarta'));
    $admin = User::factory()->create(['peran' => 'admin']);
    $data = paketInputFixture([
        'zona' => 3,
        'zona_manual' => true,
        'status' => 'terkirim',
        'no_resi' => 'FORGED-RESI',
        'tanggal_masuk' => '2000-01-01',
        'tarif_per_kg' => 1,
        'ongkir' => 1,
        'biaya_cod' => 1,
        'nilai_cod' => 100000,
    ]);

    $response = $this->actingAs($admin)->post('/admin/paket', $data);

    $paket = Paket::sole();
    $response->assertRedirectToRoute('admin.paket.struk', $paket)->assertSessionHasNoErrors();
    $this->assertDatabaseHas('paket', [
        'id' => $paket->id,
        'no_resi' => 'PKE-261115-0001',
        'zona' => 1,
        'zona_manual' => false,
        'berat_tagih' => 2,
        'tarif_per_kg' => 8000,
        'ongkir' => 16000,
        'biaya_cod' => 2000,
        'status' => 'diterima',
        'dibuat_oleh' => $admin->id,
        'penerima_telepon' => '081111111111',
        'kurir_id' => null,
        'jumlah_gagal' => 0,
        'disetor_pada' => null,
    ]);
    expect($paket->tanggal_masuk->toDateString())->toBe('2026-11-15');
    $this->assertDatabaseHas('paket_riwayat', [
        'paket_id' => $paket->id,
        'user_id' => $admin->id,
        'status_dari' => null,
        'status_ke' => 'diterima',
        'pelaku_peran' => 'admin',
    ]);
});

test('weight rounding express surcharge and COD fees follow the required calculations', function (string $berat, string $layanan, int $cod, int $beratTagih, int $ongkir, int $biayaCod) {
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => Http::response(['zona' => 1])]);
    $admin = User::factory()->create(['peran' => 'admin']);
    $data = paketInputFixture(['berat_kg' => $berat, 'layanan' => $layanan, 'nilai_cod' => $cod]);

    $this->actingAs($admin)->post('/admin/paket', $data)->assertRedirect()->assertSessionHasNoErrors();

    $this->assertDatabaseHas('paket', ['berat_tagih' => $beratTagih, 'ongkir' => $ongkir, 'biaya_cod' => $biayaCod, 'nilai_cod' => $cod]);
})->with([
    'minimum one kilogram without COD' => ['0.01', 'reguler', 0, 1, 8000, 0],
    'round up weight and add express surcharge' => ['1.01', 'express', 50000, 2, 24000, 2000],
    'round fractional COD fee to a whole rupiah' => ['1.00', 'reguler', 200001, 1, 8000, 4001],
]);

test('manual zone is required when the API cannot provide a zone and failed submissions do not consume a receipt number', function () {
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => Http::response(['zona' => null])]);
    $admin = User::factory()->create(['peran' => 'admin']);
    $data = paketInputFixture(['kota_tujuan' => 'Atlantis']);

    $this->actingAs($admin)->from('/admin/paket/create')->post('/admin/paket', $data)
        ->assertRedirect('/admin/paket/create')
        ->assertSessionHasErrors('zona')
        ->assertSessionHasInput('kota_tujuan', 'Atlantis');

    $this->assertDatabaseCount('paket', 0);
    $this->assertDatabaseCount('paket_riwayat', 0);
    $this->assertDatabaseCount('resi_harian', 0);
});

test('a valid manual zone keeps package creation available during API failure', function (bool $connectionFailure) {
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => $connectionFailure ? Http::failedConnection() : Http::response(['zona' => null])]);
    $admin = User::factory()->create(['peran' => 'admin']);
    $data = paketInputFixture(['zona' => 3, 'kota_tujuan' => 'Atlantis']);

    $this->actingAs($admin)->post('/admin/paket', $data)->assertRedirect()->assertSessionHasNoErrors();

    $this->assertDatabaseHas('paket', ['zona' => 3, 'zona_manual' => true, 'ongkir' => 40000, 'tarif_per_kg' => 20000]);
})->with(['unknown city' => false, 'connection failure' => true]);

test('invalid package input is rejected before API access or database writes', function (array $overrides, string $field) {
    $admin = User::factory()->create(['peran' => 'admin']);
    $data = paketInputFixture($overrides);

    $this->actingAs($admin)->post('/admin/paket', $data)->assertSessionHasErrors($field);

    $this->assertDatabaseCount('paket', 0);
    Http::assertNothingSent();
})->with([
    'phone contains letters' => [['penerima_telepon' => '0812ABCDEF'], 'penerima_telepon'],
    'phone too short' => [['penerima_telepon' => '08123'], 'penerima_telepon'],
    'weight is zero' => [['berat_kg' => '0'], 'berat_kg'],
    'too many weight decimal places' => [['berat_kg' => '1.001'], 'berat_kg'],
    'unknown sender' => [['pelanggan_id' => 999999], 'pelanggan_id'],
    'unsupported service' => [['layanan' => 'premium'], 'layanan'],
]);

test('receipt numbers are unique within a day and restart on the next local day', function () {
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => Http::response(['zona' => 1])]);
    $admin = User::factory()->create(['peran' => 'admin']);
    $data = paketInputFixture();
    $this->actingAs($admin);
    $this->travelTo(Carbon::parse('2026-11-15 23:59:00', 'Asia/Jakarta'));

    $this->post('/admin/paket', $data)->assertRedirect();
    $this->post('/admin/paket', $data)->assertRedirect();
    $this->travelTo(Carbon::parse('2026-11-16 00:01:00', 'Asia/Jakarta'));
    $this->post('/admin/paket', $data)->assertRedirect();

    expect(Paket::orderBy('id')->pluck('no_resi')->all())->toBe(['PKE-261115-0001', 'PKE-261115-0002', 'PKE-261116-0001']);
    $this->assertDatabaseHas('resi_harian', ['tanggal' => '2026-11-15', 'nomor_terakhir' => 2]);
    $this->assertDatabaseHas('resi_harian', ['tanggal' => '2026-11-16', 'nomor_terakhir' => 1]);
});

test('receipt generation skips a number already present in imported package data', function () {
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => Http::response(['zona' => 1])]);
    $this->travelTo(Carbon::parse('2026-11-15 10:00:00', 'Asia/Jakarta'));
    paketRecordFixture();
    $admin = User::factory()->create(['peran' => 'admin']);
    $data = paketInputFixture();

    $this->actingAs($admin)->post('/admin/paket', $data)->assertRedirect()->assertSessionHasNoErrors();

    $this->assertDatabaseHas('paket', ['no_resi' => 'PKE-261115-0002']);
    $this->assertDatabaseCount('paket', 2);
});

test('changing a tariff leaves old package and receipt charges unchanged', function () {
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => Http::response(['zona' => 1])]);
    $admin = User::factory()->create(['peran' => 'admin']);
    $data = paketInputFixture(['nilai_cod' => 50000]);
    $this->actingAs($admin)->post('/admin/paket', $data)->assertRedirect();
    $oldPaket = Paket::sole();
    TarifZona::whereKey(1)->update(['harga_per_kg' => 12000]);

    $this->post('/admin/paket', $data)->assertRedirect();
    $this->get('/admin/paket/'.$oldPaket->id.'/struk')->assertOk()->assertViewHas('paket', fn (Paket $paket) => $paket->tarif_per_kg === 8000 && $paket->ongkir === 16000 && $paket->biaya_cod === 2000);

    $this->assertDatabaseHas('paket', ['id' => $oldPaket->id, 'tarif_per_kg' => 8000, 'ongkir' => 16000]);
    $this->assertDatabaseHas('paket', ['tarif_per_kg' => 12000, 'ongkir' => 24000]);
});

test('package creation rolls back the package and daily counter when history cannot be recorded', function () {
    Http::fake(['https://wilayah.test/ekspedisi/wilayah*' => Http::response(['zona' => 1])]);
    $admin = User::factory()->create(['peran' => 'admin']);
    $data = paketInputFixture();
    DB::unprepared("CREATE TRIGGER reject_package_history BEFORE INSERT ON paket_riwayat BEGIN SELECT RAISE(ABORT, 'Test history failure'); END;");

    $this->actingAs($admin)->post('/admin/paket', $data)->assertServerError();

    $this->assertDatabaseCount('paket', 0);
    $this->assertDatabaseCount('paket_riwayat', 0);
    $this->assertDatabaseCount('resi_harian', 0);
});

test('admins can read the package list form detail and receipt', function () {
    $paket = paketRecordFixture();
    $admin = User::factory()->create(['peran' => 'admin']);
    $this->actingAs($admin);

    $this->get('/admin/dashboard')->assertOk()->assertSee($paket->no_resi);
    $this->get('/admin/paket')->assertOk()->assertSee($paket->no_resi);
    $this->get('/admin/paket/create')->assertOk()->assertDontSee('test-key');
    $this->get('/admin/paket/'.$paket->id)->assertOk()->assertSee($paket->penerima_nama);
    $this->get('/admin/paket/'.$paket->id.'/struk')->assertOk()->assertSee($paket->no_resi);
});

test('the admin package list marks missing historical weight for verification without changing the packet', function () {
    $paket = paketRecordFixture([
        'berat_kg' => null,
        'berat_tagih' => null,
        'ongkir' => null,
        'perlu_verifikasi' => true,
        'penerima_alamat' => null,
    ]);
    $before = $paket->fresh()->getRawOriginal();
    $this->actingAs(User::factory()->create(['peran' => 'admin']));

    $this->get('/admin/dashboard')->assertOk()->assertSee($paket->no_resi)->assertSee('Berat paket belum tersedia');
    $this->get('/admin/paket')->assertOk()->assertSee('Berat paket belum tersedia');
    expect($paket->fresh()->getRawOriginal())->toBe($before);
});

test('a missing imported recipient address does not add a weight verification label', function () {
    $paket = paketRecordFixture(['penerima_alamat' => null, 'perlu_verifikasi' => false]);
    $before = $paket->fresh()->getRawOriginal();
    $this->actingAs(User::factory()->create(['peran' => 'admin']));

    $this->get('/admin/dashboard')->assertOk()->assertSee($paket->no_resi)->assertDontSee('Berat paket belum tersedia');
    $this->get('/admin/paket')->assertOk()->assertDontSee('Berat paket belum tersedia');
    $this->get('/admin/paket/'.$paket->id)->assertOk()
        ->assertSee($paket->penerima_telepon)->assertSee('Tidak tersedia pada data historis');
    expect($paket->fresh()->getRawOriginal())->toBe($before);
});

test('admin status transitions record the actor previous status and note', function (string $initial, int $failures, string $action, string $expected) {
    $paket = paketRecordFixture(['status' => $initial, 'jumlah_gagal' => $failures]);
    $admin = User::factory()->create(['peran' => 'admin']);

    $this->actingAs($admin)->patch('/admin/paket/'.$paket->id.'/'.$action, ['catatan' => 'Catatan petugas uji'])->assertRedirect()->assertSessionHasNoErrors();

    $this->assertDatabaseHas('paket', ['id' => $paket->id, 'status' => $expected, 'jumlah_gagal' => $failures]);
    $this->assertDatabaseHas('paket_riwayat', ['paket_id' => $paket->id, 'user_id' => $admin->id, 'status_dari' => $initial, 'status_ke' => $expected, 'pelaku_peran' => 'admin', 'catatan' => 'Catatan petugas uji']);
})->with([
    'received to transit' => ['diterima', 0, 'transit', 'transit'],
    'second failed delivery to return' => ['gagal_kirim', 2, 'retur', 'retur'],
]);

test('invalid or final status transitions are rejected without changing history', function (string $initial, int $failures, string $action) {
    $paket = paketRecordFixture(['status' => $initial, 'jumlah_gagal' => $failures]);
    $admin = User::factory()->create(['peran' => 'admin']);

    $this->actingAs($admin)->patchJson('/admin/paket/'.$paket->id.'/'.$action)->assertUnprocessable()->assertJsonValidationErrors('status');

    $this->assertDatabaseHas('paket', ['id' => $paket->id, 'status' => $initial, 'jumlah_gagal' => $failures]);
    $this->assertDatabaseCount('paket_riwayat', 0);
})->with([
    'delivered is final' => ['terkirim', 0, 'transit'],
    'returned is final' => ['retur', 2, 'transit'],
    'first failure cannot be returned' => ['gagal_kirim', 1, 'retur'],
    'received cannot jump to return' => ['diterima', 0, 'retur'],
]);

test('manager and courier roles cannot use admin package endpoints even through direct requests', function (string $role) {
    $paket = paketRecordFixture();
    $user = User::factory()->create(['peran' => $role]);
    $this->actingAs($user);
    $paths = [
        ['GET', '/admin/paket'],
        ['GET', '/admin/paket/create'],
        ['GET', '/admin/paket/cek-zona?kota=Bandung'],
        ['POST', '/admin/paket'],
        ['GET', '/admin/paket/'.$paket->id],
        ['GET', '/admin/paket/'.$paket->id.'/struk'],
        ['PATCH', '/admin/paket/'.$paket->id.'/transit'],
        ['PATCH', '/admin/paket/'.$paket->id.'/retur'],
    ];

    foreach ($paths as [$method, $path]) {
        $this->call($method, $path)->assertForbidden();
    }

    Http::assertNothingSent();
    $this->assertDatabaseHas('paket', ['id' => $paket->id, 'status' => 'diterima']);
    $this->assertDatabaseCount('paket_riwayat', 0);
})->with(['manager' => 'manajer', 'courier' => 'kurir']);

test('guests must log in before using package pages and lookup', function (string $path) {
    $this->get($path)->assertRedirectToRoute('login');

    Http::assertNothingSent();
})->with(['/admin/paket', '/admin/paket/create', '/admin/paket/cek-zona?kota=Bandung']);

test('generic package editing and deletion routes are not exposed', function () {
    $paket = paketRecordFixture();
    $admin = User::factory()->create(['peran' => 'admin']);
    $this->actingAs($admin);

    $this->delete('/admin/paket/'.$paket->id)->assertMethodNotAllowed();
    $this->put('/admin/paket/'.$paket->id, ['ongkir' => 1])->assertMethodNotAllowed();
    $this->get('/admin/paket/'.$paket->id.'/edit')->assertNotFound();

    $this->assertModelExists($paket);
    $this->assertDatabaseHas('paket', ['id' => $paket->id, 'ongkir' => 16000]);
});
