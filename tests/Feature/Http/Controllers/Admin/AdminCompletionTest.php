<?php

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
        throw new RuntimeException('Admin tests require SQLite :memory:.');
    }
    $this->withoutVite();
    config([
        'services.pusat_wilayah.url' => 'https://wilayah.test/ekspedisi',
        'services.pusat_wilayah.api_key' => 'test-key',
    ]);
    Http::preventStrayRequests();
});

function adminOfficialFiles(): array
{
    $file = fn ($name) => new UploadedFile(database_path('data/ukk/Data_Awal/'.$name), $name, 'text/csv', null, true);

    return ['kurir_csv' => $file('kurir.csv'), 'pelanggan_csv' => $file('pelanggan.csv'), 'paket_csv' => $file('paket_historis.csv')];
}

function adminFakeZones(): void
{
    Http::fake(fn ($request) => Http::response(['zona' => match ($request['kota']) {
        'Bandung', 'Cimahi', 'Soreang' => 1,
        'Bekasi', 'Bogor', 'Cirebon', 'Garut', 'Sukabumi', 'Tasikmalaya' => 2,
        default => 3,
    }]));
}

test('admin can upload the official initial data without losing historical facts', function () {
    $this->seed();
    adminFakeZones();
    $admin = User::where('peran', 'admin')->firstOrFail();
    $this->actingAs($admin)->get('/admin/impor')->assertOk();
    $this->post('/admin/impor', adminOfficialFiles())->assertRedirectToRoute('admin.impor.index')->assertSessionHas('hasil_impor');
    expect(Kurir::count())->toBe(8);
    expect(Pelanggan::count())->toBe(40);
    expect(Paket::count())->toBe(60);
    expect(Paket::whereNull('berat_kg')->count())->toBe(5);
    expect(Paket::whereNull('ongkir')->count())->toBe(5);
    expect(Paket::where('perlu_verifikasi', true)->count())->toBe(5);
    expect(Paket::whereNull('penerima_alamat')->count())->toBe(60);
    expect(Paket::where('zona', 3)->count())->toBeGreaterThan(0);
    expect(Paket::where('status', 'terkirim')->where('nilai_cod', '>', 0)->whereNotNull('disetor_pada')->sum('nilai_cod'))->toBe(2306000);
    expect(Kurir::where('kode', 'KUR-02')->firstOrFail()->paket()->where('status', 'dikirim')->count())->toBe(4);
    $first = Paket::orderBy('id')->firstOrFail();
    $snapshot = $first->getRawOriginal();
    TarifZona::query()->update(['harga_per_kg' => 99999]);
    $this->post('/admin/impor', adminOfficialFiles())->assertRedirectToRoute('admin.impor.index');
    expect(Paket::count())->toBe(60);
    expect($first->fresh()->getRawOriginal())->toBe($snapshot);
});

test('demo seeder tops up KUR-02 to twenty without resetting history accounts or tariffs', function () {
    $this->seed();
    adminFakeZones();
    $this->actingAs(User::where('peran', 'admin')->firstOrFail())->post('/admin/impor', adminOfficialFiles());
    $historical = Paket::all()->mapWithKeys(fn ($p) => [$p->id => $p->getRawOriginal()])->all();
    $this->seed(DemoSeeder::class);
    $kurir = Kurir::where('kode', 'KUR-02')->firstOrFail();
    expect($kurir->paket()->where('status', 'dikirim')->count())->toBe(20);
    expect(Paket::count())->toBe(76);
    expect($kurir->user->wajib_ganti_password)->toBeTrue();
    $kurir->user->update(['password' => 'PasswordSudahDiganti123!', 'wajib_ganti_password' => false]);
    $hash = $kurir->user->fresh()->password;
    TarifZona::where('zona', 1)->update(['harga_per_kg' => 15000]);
    $this->seed();
    $this->seed(DemoSeeder::class);
    expect(Paket::count())->toBe(76);
    expect($kurir->user->fresh()->password)->toBe($hash);
    expect($kurir->user->fresh()->wajib_ganti_password)->toBeFalse();
    expect(TarifZona::find(1)->harga_per_kg)->toBe(15000);
    foreach ($historical as $id => $record) {
        expect(Paket::find($id)->getRawOriginal())->toBe($record);
    }
    $candidate = Paket::where('status', 'transit')->firstOrFail();
    $before = $candidate->getRawOriginal();
    $this->post('/admin/penugasan/'.$candidate->id, ['kurir_id' => $kurir->id])->assertSessionHasErrors('kurir_id');
    expect($candidate->fresh()->getRawOriginal())->toBe($before);
});

function adminSetoranFixture(array $overrides = []): array
{
    $admin = User::factory()->create(['peran' => 'admin']);
    TarifZona::firstOrCreate(['zona' => 1], ['harga_per_kg' => 8000]);
    $customer = Pelanggan::create(['nama' => 'Pengirim Uji', 'telepon' => '081234567890', 'alamat' => 'Alamat pengirim']);
    $kurir = Kurir::create(['kode' => 'KUR-UJI', 'nama' => 'Kurir Uji', 'telepon' => '081234567891', 'aktif' => true]);
    $paket = Paket::create(array_merge([
        'no_resi' => 'PKE-261117-9991', 'tanggal_masuk' => '2026-11-17', 'pelanggan_id' => $customer->id,
        'penerima_nama' => 'Penerima Uji', 'penerima_telepon' => '081234567892', 'penerima_alamat' => 'Alamat penerima',
        'kota_tujuan' => 'Bandung', 'zona' => 1, 'kurir_id' => $kurir->id, 'berat_kg' => '1',
        'berat_tagih' => 1, 'tarif_per_kg' => 8000, 'ongkir' => 8000, 'nilai_cod' => 100000, 'biaya_cod' => 2000, 'status' => 'terkirim',
    ], $overrides));

    return compact('admin', 'paket', 'kurir');
}

test('admin records one full COD settlement without altering delivery status or history', function () {
    extract(adminSetoranFixture());
    $this->actingAs($admin)->get('/admin/setoran')->assertOk()->assertSee($paket->no_resi);
    $this->patch('/admin/setoran/'.$paket->id, ['jumlah' => 1])->assertRedirectToRoute('admin.setoran.index');
    expect($paket->fresh()->disetor_pada)->not->toBeNull();
    expect($paket->fresh()->disetor_oleh)->toBe($admin->id);
    expect($paket->fresh()->nilai_cod)->toBe(100000);
    expect($paket->fresh()->status)->toBe('terkirim');
    expect($paket->riwayat()->count())->toBe(0);
    $first = $paket->fresh()->getRawOriginal();
    $this->patch('/admin/setoran/'.$paket->id)->assertSessionHasErrors('paket');
    expect($paket->fresh()->getRawOriginal())->toBe($first);
});

test('admin can read tariffs but has no tariff write endpoint', function () {
    $this->seed();
    $this->actingAs(User::where('peran', 'admin')->firstOrFail())->get('/admin/tarif')->assertOk()->assertSee('8.000');
    $this->patch('/admin/tarif/1', ['harga_per_kg' => 1])->assertNotFound();
    expect(TarifZona::find(1)->harga_per_kg)->toBe(8000);
});

test('admin changes their password with the current password and confirmation', function () {
    $admin = User::factory()->create(['peran' => 'admin']);
    $this->actingAs($admin)->get('/admin/ganti-password')->assertOk();
    $this->patch('/admin/ganti-password', ['current_password' => 'salah', 'password' => 'PasswordBaru123!', 'password_confirmation' => 'PasswordBaru123!'])
        ->assertSessionHasErrors('current_password');
    $this->patch('/admin/ganti-password', ['current_password' => 'password123', 'password' => 'PasswordBaru123!', 'password_confirmation' => 'PasswordBaru123!'])
        ->assertRedirectToRoute('admin.password.edit');
    expect(Hash::check('PasswordBaru123!', $admin->fresh()->password))->toBeTrue();
    $this->post('/logout');
    $this->post('/login', ['email' => $admin->email, 'password' => 'password123'])->assertSessionHasErrors('email');
    $this->post('/login', ['email' => $admin->email, 'password' => 'PasswordBaru123!'])->assertRedirectToRoute('dashboard');
});

test('historical packet pages distinguish unknown prices and show the history actor', function () {
    extract(adminSetoranFixture(['ongkir' => null, 'berat_kg' => null, 'berat_tagih' => null, 'penerima_alamat' => null, 'perlu_verifikasi' => true]));
    $actor = User::factory()->create(['nama' => 'Petugas Sebelumnya', 'peran' => 'admin']);
    $paket->riwayat()->create(['user_id' => $actor->id, 'status_ke' => 'terkirim', 'pelaku_peran' => 'admin', 'catatan' => 'Catatan riwayat uji']);
    $this->actingAs($admin)->get('/admin/paket/'.$paket->id)->assertOk()->assertSee('Belum diketahui')->assertSee('Petugas Sebelumnya');
    $this->get('/admin/paket/'.$paket->id.'/struk')->assertOk()->assertSee('Belum diketahui');
});

test('API failures allow manual zones and a safe retry of the same initial files', function (string $failure) {
    $this->seed();
    Http::fake(fn () => $failure === 'timeout' ? Http::failedConnection() : Http::response(['zona' => null], $failure === 'unauthorized' ? 401 : 200));
    $this->actingAs(User::where('peran', 'admin')->firstOrFail())->post('/admin/impor', adminOfficialFiles())
        ->assertRedirectToRoute('admin.impor.index');
    expect(Paket::count())->toBe(0);
    expect(session('hasil_impor.paket.gagal'))->toBe(63);
    expect(session('hasil_impor.kota_manual'))->toHaveCount(15);
    $zones = [];
    foreach (session('hasil_impor.kota_manual') as $key => $city) {
        $zones[$key] = match ($city) {
            'Bandung', 'Cimahi', 'Soreang' => 1,
            'Garut', 'Bogor', 'Bekasi', 'Sukabumi', 'Cirebon', 'Tasikmalaya' => 2,
            default => 3,
        };
    }
    $this->get('/admin/impor')->assertOk()->assertSee('Zona Manual');
    $this->post('/admin/impor', adminOfficialFiles() + ['zona_manual' => $zones])->assertRedirectToRoute('admin.impor.index');
    expect(Paket::count())->toBe(60);
    expect(Paket::where('zona_manual', true)->count())->toBe(60);
    expect(session('hasil_impor.paket.duplikat'))->toBe(3);
})->with(['unknown city', 'unauthorized', 'timeout']);

test('automatic zones take priority over submitted manual overrides', function () {
    $this->seed();
    adminFakeZones();
    $this->actingAs(User::where('peran', 'admin')->firstOrFail())->post('/admin/impor', adminOfficialFiles() + ['zona_manual' => ['bandung' => 3]]);
    expect(Paket::where('kota_tujuan', 'Bandung')->where('zona', '!=', 1)->count())->toBe(0);
    expect(Paket::where('zona_manual', true)->count())->toBe(0);
});

test('initial imports cannot add active deliveries to a full or inactive courier', function (bool $active, int $capacity) {
    $this->seed();
    adminFakeZones();
    $this->actingAs(User::where('peran', 'admin')->firstOrFail())->post('/admin/impor', adminOfficialFiles());
    $kurir = Kurir::where('kode', 'KUR-02')->firstOrFail();
    if ($capacity === 20) {
        $this->seed(DemoSeeder::class);
    } else {
        $kurir->update(['aktif' => $active]);
    }
    $files = adminOfficialFiles();
    $files['paket_csv'] = UploadedFile::fake()->createWithContent('paket_historis.csv',
        "no_resi,tanggal_terima,pengirim,penerima,telepon_penerima,kota_tujuan,berat_kg,layanan,status,kode_kurir,nilai_cod\n".
        'PKE-261118-9001,2026-11-18,'.Pelanggan::orderBy('id')->firstOrFail()->nama.
        ",Penerima Tambahan,081234567899,Bandung,1,reguler,Dikirim,KUR-02,0\n");
    $before = Paket::count();
    $this->post('/admin/impor', $files)->assertRedirectToRoute('admin.impor.index');
    expect(Paket::count())->toBe($before);
    expect(session('hasil_impor.paket.gagal'))->toBe(1);
    expect($kurir->paket()->where('status', 'dikirim')->count())->toBe($capacity);
})->with([[true, 20], [false, 4]]);

test('invalid CSV rows are reported while valid rows continue and phone normalization preserves leading zero', function () {
    $this->seed();
    $files = [
        'kurir_csv' => UploadedFile::fake()->createWithContent('kurir.csv', "kode,nama,telepon\nKUR-01,kURIR uJI,6281234567890\nKUR-02,Salah Huruf,0812ABC3456789\nKUR-03,Terlalu Pendek,1234\nKUR-04,Tidak Lengkap\n"),
        'pelanggan_csv' => UploadedFile::fake()->createWithContent('pelanggan.csv', "nama,telepon,alamat,kota\ntOKO uJI,81234567891,Jl. Uji,Bandung\n"),
        'paket_csv' => UploadedFile::fake()->createWithContent('paket_historis.csv', "no_resi,tanggal_terima,pengirim,penerima,telepon_penerima,kota_tujuan,berat_kg,layanan,status,kode_kurir,nilai_cod\n"),
    ];
    $this->actingAs(User::where('peran', 'admin')->firstOrFail())->post('/admin/impor', $files)->assertRedirectToRoute('admin.impor.index');
    expect(Kurir::count())->toBe(1);
    expect(Kurir::first()->telepon)->toBe('081234567890');
    expect(session('hasil_impor.kurir.gagal'))->toBe(3);
    expect(Pelanggan::first()->telepon)->toBe('081234567891');
    expect(Pelanggan::first()->alamat)->toBe('Jl. Uji, Bandung');
    $this->get('/admin/impor')->assertOk()->assertSee('Baris 3')->assertSee('Baris 4')->assertSee('Baris 5');
});

test('a malformed upload header is rejected before any master data is written', function () {
    $this->seed();
    $files = adminOfficialFiles();
    $files['paket_csv'] = UploadedFile::fake()->createWithContent('paket_historis.csv', "kolom_salah\nisi\n");
    $this->actingAs(User::where('peran', 'admin')->firstOrFail())->post('/admin/impor', $files)->assertSessionHasErrors('paket_csv');
    expect(Kurir::count())->toBe(0);
    expect(Pelanggan::count())->toBe(0);
});

test('COD settlement rejects ineligible delivery states or non-COD packets', function (string $status, int $cod) {
    extract(adminSetoranFixture(['status' => $status, 'nilai_cod' => $cod]));
    $this->actingAs($admin)->patch('/admin/setoran/'.$paket->id)->assertSessionHasErrors('paket');
    expect($paket->fresh()->disetor_pada)->toBeNull();
})->with([['dikirim', 100000], ['retur', 100000], ['diterima', 100000], ['terkirim', 0]]);

test('recording a settlement clears outstanding COD while preserving the couriers delivered list', function () {
    extract(adminSetoranFixture());
    $user = User::factory()->create(['peran' => 'kurir', 'wajib_ganti_password' => false]);
    $kurir->update(['user_id' => $user->id]);
    $this->actingAs($user)->get('/kurir/cod')->assertOk()->assertSee($paket->no_resi);
    $this->actingAs($admin)->patch('/admin/setoran/'.$paket->id)->assertRedirectToRoute('admin.setoran.index');
    $this->actingAs($user)->get('/kurir/cod')->assertOk()
        ->assertViewHas('pakets', fn ($pakets) => $pakets->total() === 1 && $pakets->first()->id === $paket->id)
        ->assertSee('Sudah disetor')
        ->assertViewHas('totalBelumDisetor', 0);
});

$adminPages = [
    ['GET', '/admin/impor'], ['POST', '/admin/impor'], ['GET', '/admin/setoran'],
    ['PATCH', '/admin/setoran/{paket}'], ['GET', '/admin/tarif'],
    ['GET', '/admin/ganti-password'], ['PATCH', '/admin/ganti-password'],
];

test('non-admin users cannot use the new admin features', function (string $method, string $uri, string $role) {
    ['paket' => $paket] = adminSetoranFixture();
    $user = User::factory()->create(['peran' => $role]);
    $this->actingAs($user)->call($method, str_replace('{paket}', $paket->id, $uri))->assertForbidden();
})->with($adminPages)->with(['manajer', 'kurir']);

test('guests must log in before using the new admin features', function (string $method, string $uri) {
    $this->call($method, str_replace('{paket}', '999', $uri))->assertRedirectToRoute('login');
})->with($adminPages);
