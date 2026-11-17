<?php

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
        throw new RuntimeException('Master tests require SQLite :memory:.');
    }
    $this->withoutVite();
});

test('admin creates and edits customer and courier profiles without changing account roles', function () {
    $admin = User::factory()->create(['peran' => 'admin']);
    $this->actingAs($admin)->post('/admin/pelanggan', [
        'nama' => 'Toko Awal', 'telepon' => '081234567890', 'alamat' => 'Soreang',
    ])->assertRedirectToRoute('admin.pelanggan.index');
    $pelanggan = Pelanggan::firstOrFail();
    $this->patch('/admin/pelanggan/'.$pelanggan->id, [
        'nama' => 'Toko Baru', 'telepon' => '081234567891', 'alamat' => 'Bandung',
    ])->assertRedirectToRoute('admin.pelanggan.index');
    expect($pelanggan->fresh()->nama)->toBe('Toko Baru');

    $this->post('/admin/kurir', ['kode' => 'KUR-01', 'nama' => 'Kurir Awal', 'telepon' => '081234567892'])
        ->assertRedirectToRoute('admin.kurir.index');
    $kurir = Kurir::firstOrFail();
    expect($kurir->user_id)->toBeNull();
    $this->post('/admin/kurir/'.$kurir->id.'/akun', [
        'password' => 'Sementara123!', 'password_confirmation' => 'Sementara123!', 'peran' => 'admin',
    ])->assertRedirectToRoute('admin.kurir.index');
    $account = $kurir->fresh()->user;
    expect($account->peran)->toBe('kurir');
    expect($account->wajib_ganti_password)->toBeTrue();
    expect(Hash::check('Sementara123!', $account->password))->toBeTrue();
    $this->patch('/admin/kurir/'.$kurir->id, ['kode' => 'KUR-01', 'nama' => 'Kurir Baru', 'telepon' => '081234567893'])
        ->assertRedirectToRoute('admin.kurir.index');
    expect($account->fresh()->nama)->toBe('Kurir Baru');
    $count = User::count();
    $this->post('/admin/kurir/'.$kurir->id.'/akun', ['password' => 'Duplikat123!', 'password_confirmation' => 'Duplikat123!'])
        ->assertSessionHasErrors('password');
    expect(User::count())->toBe($count);
});

test('admin reset requires a valid temporary password and enforces change on next courier access', function () {
    $admin = User::factory()->create(['peran' => 'admin']);
    $account = User::factory()->create(['peran' => 'kurir', 'wajib_ganti_password' => false]);
    $kurir = Kurir::create(['user_id' => $account->id, 'kode' => 'KUR-01', 'nama' => 'Kurir Uji', 'telepon' => '081234567890']);
    $this->actingAs($admin)->patch('/admin/kurir/'.$kurir->id.'/akun/reset-password', ['password' => 'pendek', 'password_confirmation' => 'pendek'])
        ->assertSessionHasErrors('password');
    expect($account->fresh()->wajib_ganti_password)->toBeFalse();
    $this->patch('/admin/kurir/'.$kurir->id.'/akun/reset-password', ['password' => 'ResetBaru123!', 'password_confirmation' => 'ResetBaru123!'])
        ->assertRedirectToRoute('admin.kurir.index');
    expect($account->fresh()->wajib_ganti_password)->toBeTrue();
    expect(Hash::check('ResetBaru123!', $account->fresh()->password))->toBeTrue();
    $this->post('/logout');
    $this->post('/kurir/login', ['kode' => $kurir->kode, 'password' => 'password123'])->assertSessionHasErrors('kode');
    $this->post('/kurir/login', ['kode' => $kurir->kode, 'password' => 'ResetBaru123!'])->assertRedirectToRoute('kurir.password.edit');
    $this->get('/kurir/cod')->assertRedirectToRoute('kurir.password.edit');
});

test('invalid phone numbers cannot enter customer or courier profiles', function (string $path, string $phone) {
    $this->actingAs(User::factory()->create(['peran' => 'admin']))
        ->post('/admin/'.$path, ['kode' => 'KUR-01', 'nama' => 'Uji', 'telepon' => $phone, 'alamat' => 'Alamat'])
        ->assertSessionHasErrors('telepon');
    expect(Kurir::count())->toBe(0);
    expect(Pelanggan::count())->toBe(0);
})->with(['pelanggan', 'kurir'])->with(['0812ABC567890', '123456789']);

test('courier deactivation preserves profiles accounts deliveries and COD then permits reactivation', function () {
    $admin = User::factory()->create(['peran' => 'admin']);
    $account = User::factory()->create(['peran' => 'kurir']);
    $kurir = Kurir::create(['user_id' => $account->id, 'kode' => 'KUR-01', 'nama' => 'Kurir Uji', 'telepon' => '081234567890']);
    $pelanggan = Pelanggan::create(['nama' => 'Toko Uji', 'telepon' => '081234567891', 'alamat' => 'Soreang']);
    TarifZona::create(['zona' => 1, 'harga_per_kg' => 8000]);
    $paket = Paket::create([
        'no_resi' => 'PKE-261118-0001', 'pelanggan_id' => $pelanggan->id, 'kurir_id' => $kurir->id, 'zona' => 1,
        'tanggal_masuk' => '2026-11-18', 'penerima_nama' => 'Penerima Uji', 'penerima_telepon' => '081234567892',
        'penerima_alamat' => 'Bandung', 'kota_tujuan' => 'Bandung', 'status' => 'dikirim', 'nilai_cod' => 100000,
    ]);
    $this->actingAs($admin)->patch('/admin/kurir/'.$kurir->id.'/nonaktifkan')->assertSessionHasErrors('kurir');
    expect($kurir->fresh()->aktif)->toBeTrue();
    $paket->update(['status' => 'terkirim']);
    $original = $paket->fresh()->getRawOriginal();
    $this->patch('/admin/kurir/'.$kurir->id.'/nonaktifkan')->assertRedirectToRoute('admin.kurir.index');
    expect($kurir->fresh()->aktif)->toBeFalse();
    expect($kurir->fresh()->user_id)->toBe($account->id);
    expect($paket->fresh()->getRawOriginal())->toBe($original);
    $this->patch('/admin/kurir/'.$kurir->id.'/aktifkan')->assertRedirectToRoute('admin.kurir.index');
    expect($kurir->fresh()->aktif)->toBeTrue();
});

test('only admins can mutate master profiles or courier accounts', function (string $role, string $method, string $path) {
    $account = User::factory()->create(['peran' => 'kurir']);
    $kurir = Kurir::create(['user_id' => $account->id, 'kode' => 'KUR-01', 'nama' => 'Kurir Uji', 'telepon' => '081234567890']);
    $pelanggan = Pelanggan::create(['nama' => 'Toko Uji', 'telepon' => '081234567891', 'alamat' => 'Soreang']);
    $id = str_starts_with($path, 'pelanggan') ? $pelanggan->id : $kurir->id;
    $this->actingAs(User::factory()->create(['peran' => $role]))
        ->call($method, '/admin/'.str_replace('{id}', $id, $path), ['password' => 'BukanHak123!'])
        ->assertForbidden();
})->with(['manajer', 'kurir'])->with([
    ['POST', 'pelanggan'], ['PATCH', 'pelanggan/{id}'], ['POST', 'kurir'], ['PATCH', 'kurir/{id}'],
    ['PATCH', 'kurir/{id}/nonaktifkan'], ['PATCH', 'kurir/{id}/aktifkan'],
    ['POST', 'kurir/{id}/akun'], ['PATCH', 'kurir/{id}/akun/reset-password'],
]);
