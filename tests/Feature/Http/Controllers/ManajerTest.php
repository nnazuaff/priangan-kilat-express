<?php

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use App\Services\LaporanService;
use App\Services\PaketService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
        throw new RuntimeException('Manager tests require SQLite :memory:.');
    }
    $this->withoutVite();
    Http::preventStrayRequests();
});

function manajerFixture(): array
{
    foreach ([1 => 8000, 2 => 12000, 3 => 20000] as $zona => $harga) {
        TarifZona::firstOrCreate(['zona' => $zona], ['harga_per_kg' => $harga]);
    }
    $manajer = User::factory()->create(['peran' => 'manajer']);
    $pelanggan = Pelanggan::create(['nama' => 'Pelanggan Laporan', 'telepon' => '081234567890', 'alamat' => 'Jl. Laporan Bandung']);
    $kurir = Kurir::create(['kode' => 'KUR-LAP', 'nama' => 'Kurir Laporan', 'telepon' => '081234567891', 'aktif' => true]);

    return compact('manajer', 'pelanggan', 'kurir');
}

function manajerPaket(array $fixture, array $override = []): Paket
{
    static $nomor = 9000;

    return Paket::create(array_merge([
        'no_resi' => 'PKE-261117-'.(++$nomor), 'tanggal_masuk' => '2026-11-17',
        'pelanggan_id' => $fixture['pelanggan']->id, 'kurir_id' => $fixture['kurir']->id,
        'penerima_nama' => 'Penerima Laporan', 'penerima_telepon' => '081234567892',
        'penerima_alamat' => 'Jl. Penerima', 'kota_tujuan' => 'Bandung', 'zona' => 1,
        'berat_kg' => 1, 'berat_tagih' => 1, 'tarif_per_kg' => 8000, 'ongkir' => 8000,
        'nilai_cod' => 0, 'biaya_cod' => 0, 'status' => 'diterima',
    ], $override));
}

$manajerEndpoints = [
    ['GET', '/manajer/dashboard'], ['GET', '/manajer/laporan'], ['GET', '/manajer/tarif'],
    ['GET', '/manajer/tarif/1/edit'], ['PATCH', '/manajer/tarif/1'],
    ['GET', '/manajer/pelanggan'], ['GET', '/manajer/kurir'],
    ['GET', '/manajer/ganti-password'], ['PATCH', '/manajer/ganti-password'],
];

test('all manager endpoints require the manager role including direct URLs', function (string $method, string $uri, string $role) {
    manajerFixture();
    $user = User::factory()->create(['peran' => $role]);
    $this->actingAs($user)->call($method, $uri, ['harga_per_kg' => 10])->assertForbidden();
    expect(TarifZona::find(1)->harga_per_kg)->toBe(8000);
})->with($manajerEndpoints)->with(['admin', 'kurir']);

test('all manager endpoints require login', function (string $method, string $uri) {
    $this->call($method, $uri)->assertRedirectToRoute('login');
})->with($manajerEndpoints);

test('manager dashboard is a working reports page', function () {
    $fixture = manajerFixture();
    $this->actingAs($fixture['manajer'])->get('/dashboard')->assertRedirectToRoute('manajer.dashboard');
    $this->get('/manajer/dashboard')->assertOk()->assertSee('Laporan operasional')->assertSee('Rekap COD per kurir');
});

test('period reports include both entry-date boundaries and all current statuses without using update dates', function () {
    $fixture = manajerFixture();
    manajerPaket($fixture, ['tanggal_masuk' => '2026-10-31', 'ongkir' => 111]);
    manajerPaket($fixture, ['tanggal_masuk' => '2026-11-01', 'status' => 'retur', 'ongkir' => 8000, 'biaya_cod' => 2000, 'updated_at' => '2026-12-30 12:00:00']);
    manajerPaket($fixture, ['tanggal_masuk' => '2026-11-30', 'status' => 'terkirim', 'zona' => 2, 'ongkir' => 12000, 'biaya_cod' => 3000]);
    manajerPaket($fixture, ['tanggal_masuk' => '2026-11-17', 'status' => 'gagal_kirim', 'ongkir' => 16000]);
    manajerPaket($fixture, ['tanggal_masuk' => '2026-12-01', 'ongkir' => 222]);
    $this->actingAs($fixture['manajer'])->get('/manajer/laporan?mulai=2026-11-01&selesai=2026-11-30')
        ->assertOk()
        ->assertViewHas('pengiriman', fn ($rows) => $rows->sum('jumlah') === 3
            && $rows->firstWhere('status', 'retur')['jumlah'] === 1
            && $rows->firstWhere('status', 'terkirim')['jumlah'] === 1
            && $rows->firstWhere('status', 'gagal_kirim')['jumlah'] === 1)
        ->assertViewHas('pendapatan', fn ($rows) => $rows->firstWhere('zona', 1)['pendapatan'] === 26000
            && $rows->firstWhere('zona', 2)['pendapatan'] === 15000
            && $rows->firstWhere('zona', 3)['pendapatan'] === 0);
});

test('a single-day report is inclusive and invalid or reversed periods are rejected', function () {
    $fixture = manajerFixture();
    manajerPaket($fixture);
    $this->actingAs($fixture['manajer'])->get('/manajer/laporan?mulai=2026-11-17&selesai=2026-11-17')
        ->assertOk()->assertViewHas('pengiriman', fn ($rows) => $rows->sum('jumlah') === 1);
    $this->get('/manajer/laporan?mulai=2026-11-20&selesai=2026-11-01')->assertSessionHasErrors('selesai');
    $this->get('/manajer/laporan?mulai=2026-02-30&selesai=2026-11-17')->assertSessionHasErrors('mulai');
    $this->get('/manajer/laporan?mulai[]=2026-11-17')->assertSessionHasErrors('mulai');
});

test('revenue distinguishes unknown shipping or COD fees from known zero and never reprices historical packets', function () {
    $fixture = manajerFixture();
    manajerPaket($fixture, ['ongkir' => 8000, 'biaya_cod' => 2000]);
    manajerPaket($fixture, ['ongkir' => null, 'biaya_cod' => 2000, 'berat_kg' => null, 'perlu_verifikasi' => true]);
    manajerPaket($fixture, ['ongkir' => 8000, 'biaya_cod' => null]);
    manajerPaket($fixture, ['zona' => 2, 'ongkir' => null, 'biaya_cod' => null]);
    $this->actingAs($fixture['manajer'])->get('/manajer/laporan?mulai=2026-11-01&selesai=2026-11-30')
        ->assertOk()->assertSee('Total belum lengkap')->assertSee('Belum diketahui')
        ->assertViewHas('pendapatan', fn ($rows) => $rows->firstWhere('zona', 1)['pendapatan'] === 10000
            && $rows->firstWhere('zona', 1)['jumlah_belum_diketahui'] === 2
            && $rows->firstWhere('zona', 2)['pendapatan'] === null);
});

test('tariff updates audit the manager and only later transactions use the new price', function () {
    $fixture = manajerFixture();
    $admin = User::factory()->create(['peran' => 'admin']);
    config(['services.pusat_wilayah.url' => 'https://pusat-wilayah.test', 'services.pusat_wilayah.api_key' => 'test-key']);
    Http::fake(fn () => Http::response(['zona' => 1]));
    $data = [
        'pelanggan_id' => $fixture['pelanggan']->id, 'penerima_nama' => 'Penerima Harga',
        'penerima_telepon' => '081234567893', 'penerima_alamat' => 'Jl. Harga',
        'kota_tujuan' => 'Bandung', 'berat_kg' => '1.1', 'layanan' => 'express', 'nilai_cod' => 100000,
    ];
    $lama = app(PaketService::class)->buat($data, $admin);
    $snapshot = $lama->fresh()->getRawOriginal();
    $this->actingAs($fixture['manajer'])->get('/manajer/tarif/1/edit')->assertOk();
    $this->patch('/manajer/tarif/1', ['harga_per_kg' => 10000])->assertRedirectToRoute('manajer.tarif.index');
    $tarif = TarifZona::find(1);
    expect($tarif->harga_per_kg)->toBe(10000);
    expect($tarif->updated_by)->toBe($fixture['manajer']->id);
    expect($tarif->updated_at)->not->toBeNull();
    $this->get('/manajer/tarif')->assertOk()->assertSee($fixture['manajer']->nama)->assertSee('10.000');
    expect($lama->fresh()->getRawOriginal())->toBe($snapshot);
    $baru = app(PaketService::class)->buat($data, $admin);
    expect($lama->ongkir)->toBe(24000);
    expect($lama->tarif_per_kg)->toBe(8000);
    expect($baru->ongkir)->toBe(30000);
    expect($baru->tarif_per_kg)->toBe(10000);
    $periode = app(LaporanService::class)->periode(now()->toDateString(), now()->toDateString());
    expect($periode['pendapatan']->firstWhere('zona', 1)['pendapatan'])->toBe(58000);
    $this->actingAs($admin)->get('/admin/paket/'.$lama->id.'/struk')->assertOk()->assertSee('24.000');
});

test('tariffs reject invalid values without modifying audit or stored packet snapshots', function (mixed $price) {
    $fixture = manajerFixture();
    $paket = manajerPaket($fixture);
    $snapshot = $paket->fresh()->getRawOriginal();
    $this->actingAs($fixture['manajer'])->patch('/manajer/tarif/1', ['harga_per_kg' => $price])->assertSessionHasErrors('harga_per_kg');
    expect(TarifZona::find(1)->harga_per_kg)->toBe(8000);
    expect(TarifZona::find(1)->updated_by)->toBeNull();
    expect($paket->fresh()->getRawOriginal())->toBe($snapshot);
})->with([-1, '8.5', 'bukan angka', 2147483648, null]);

test('COD recap is all time and separates full unpaid and paid values including inactive and missing couriers', function () {
    $fixture = manajerFixture();
    $fixture['kurir']->update(['aktif' => false]);
    Kurir::create(['kode' => 'KUR-ZERO', 'nama' => 'Kurir Tanpa COD', 'telepon' => '081234567894', 'aktif' => true]);
    manajerPaket($fixture, ['tanggal_masuk' => '2020-01-01', 'status' => 'terkirim', 'nilai_cod' => 100000, 'biaya_cod' => 2000]);
    manajerPaket($fixture, ['tanggal_masuk' => '2021-01-01', 'status' => 'terkirim', 'nilai_cod' => 250000, 'biaya_cod' => 5000, 'disetor_pada' => '2021-01-02 12:00:00']);
    manajerPaket($fixture, ['status' => 'dikirim', 'nilai_cod' => 900000]);
    manajerPaket($fixture, ['status' => 'retur', 'nilai_cod' => 800000]);
    manajerPaket($fixture, ['status' => 'terkirim', 'nilai_cod' => 0]);
    manajerPaket($fixture, ['tanggal_masuk' => '2020-01-01', 'status' => 'terkirim', 'kurir_id' => null, 'nilai_cod' => 50000]);
    $this->actingAs($fixture['manajer'])->get('/manajer/laporan?mulai=2026-11-01&selesai=2026-11-30')
        ->assertOk()->assertSee('Kurir Tanpa COD')->assertSee('Kurir tidak tercatat')->assertSee('Nonaktif')
        ->assertViewHas('cod', function ($rows) {
            $kurir = $rows->firstWhere('kode', 'KUR-LAP');

            return $kurir['aktif'] === false && $kurir['jumlah_paket'] === 2
                && $kurir['belum_disetor'] === 100000 && $kurir['sudah_disetor'] === 250000
                && $rows->firstWhere('kode', 'KUR-ZERO')['jumlah_paket'] === 0
                && $rows->firstWhere('nama', 'Kurir tidak tercatat')['belum_disetor'] === 50000;
        });
});

test('manager directories are searchable include inactive couriers and expose no write routes', function () {
    $fixture = manajerFixture();
    $fixture['kurir']->update(['aktif' => false]);
    Pelanggan::create(['nama' => 'Pengirim Lain', 'telepon' => '081234567899', 'alamat' => 'Jakarta']);
    $this->actingAs($fixture['manajer'])->get('/manajer/pelanggan?q=Laporan')->assertOk()->assertSee('Pelanggan Laporan')->assertDontSee('Pengirim Lain');
    $this->get('/manajer/pelanggan?q=081234567899')->assertOk()->assertSee('Pengirim Lain')->assertDontSee('Pelanggan Laporan');
    $this->get('/manajer/kurir?q=KUR-LAP')->assertOk()->assertSee('Kurir Laporan')->assertSee('Nonaktif');
    $this->get('/manajer/kurir?q=TidakAda')->assertOk()->assertSee('Tidak ada kurir yang cocok.');
    $this->post('/manajer/pelanggan', ['nama' => 'Dilarang'])->assertStatus(405);
    $this->patch('/manajer/kurir/'.$fixture['kurir']->id, ['nama' => 'Dilarang'])->assertNotFound();
    $this->patch('/admin/pelanggan/'.$fixture['pelanggan']->id, ['nama' => 'Dilarang'])->assertForbidden();
    $this->patch('/admin/kurir/'.$fixture['kurir']->id, ['nama' => 'Dilarang'])->assertForbidden();
    expect($fixture['kurir']->fresh()->nama)->toBe('Kurir Laporan');
});

test('manager password change requires current password minimum length and matching confirmation and stores a hash', function () {
    $fixture = manajerFixture();
    $this->actingAs($fixture['manajer'])->get('/manajer/ganti-password')->assertOk();
    $payload = ['current_password' => 'password123', 'password' => 'PasswordBaru123!', 'password_confirmation' => 'PasswordBaru123!'];
    $this->patch('/manajer/ganti-password', array_replace($payload, ['current_password' => 'salah']))->assertSessionHasErrors('current_password');
    $this->patch('/manajer/ganti-password', array_replace($payload, ['password' => 'pendek', 'password_confirmation' => 'pendek']))->assertSessionHasErrors('password');
    $this->patch('/manajer/ganti-password', array_replace($payload, ['password_confirmation' => 'tidaksama']))->assertSessionHasErrors('password');
    expect(Hash::check('password123', $fixture['manajer']->fresh()->password))->toBeTrue();
    $this->patch('/manajer/ganti-password', $payload)->assertRedirectToRoute('manajer.password.edit');
    expect($fixture['manajer']->fresh()->password)->not->toBe('PasswordBaru123!');
    expect(Hash::check('PasswordBaru123!', $fixture['manajer']->fresh()->password))->toBeTrue();
    $this->post('/logout');
    $this->post('/login', ['email' => $fixture['manajer']->email, 'password' => 'password123'])->assertSessionHasErrors('email');
    $this->post('/login', ['email' => $fixture['manajer']->email, 'password' => 'PasswordBaru123!'])->assertRedirectToRoute('dashboard');
});

test('manager can explicitly set a zero tariff without an invented positive-only pricing rule', function () {
    $fixture = manajerFixture();
    $this->actingAs($fixture['manajer'])->patch('/manajer/tarif/1', ['harga_per_kg' => 0])
        ->assertRedirectToRoute('manajer.tarif.index');
    expect(TarifZona::find(1)->harga_per_kg)->toBe(0);
});
