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
        throw new RuntimeException('Courier workflow tests require an isolated SQLite in-memory database.');
    }

    $this->withoutVite();
});

function courierWorkflowFixture(): array
{
    $admin = User::factory()->create(['peran' => 'admin']);
    $user = User::factory()->create(['peran' => 'kurir', 'wajib_ganti_password' => false]);
    $otherUser = User::factory()->create(['peran' => 'kurir', 'wajib_ganti_password' => false]);
    $kurir = Kurir::create(['user_id' => $user->id, 'kode' => 'KUR-W01', 'nama' => 'Kurir Pertama', 'telepon' => '081234567890', 'aktif' => true]);
    $otherKurir = Kurir::create(['user_id' => $otherUser->id, 'kode' => 'KUR-W02', 'nama' => 'Kurir Kedua', 'telepon' => '081234567891', 'aktif' => true]);
    $pelanggan = Pelanggan::create(['nama' => 'Pengirim Uji', 'telepon' => '081234567892', 'alamat' => 'Bandung']);
    TarifZona::firstOrCreate(['zona' => 1], ['harga_per_kg' => 8000]);
    $paket = Paket::create([
        'no_resi' => 'PKE-261118-9001', 'pelanggan_id' => $pelanggan->id,
        'tanggal_masuk' => '2026-11-18', 'penerima_nama' => 'Penerima Workflow',
        'penerima_telepon' => '081234567893', 'penerima_alamat' => 'Jalan Melati Nomor 12',
        'kota_tujuan' => 'Bandung', 'zona' => 1, 'berat_kg' => '1.00', 'berat_tagih' => 1,
        'layanan' => 'reguler', 'tarif_per_kg' => 8000, 'ongkir' => 8000,
        'nilai_cod' => 125000, 'biaya_cod' => 2500, 'status' => 'diterima', 'jumlah_gagal' => 0,
    ]);

    return compact('admin', 'user', 'otherUser', 'kurir', 'otherKurir', 'paket');
}

test('delivery moves through admin assignment into courier COD and full admin deposit', function () {
    extract(courierWorkflowFixture());

    $this->actingAs($admin)->patch(route('admin.paket.transit', $paket))->assertRedirect();
    $this->post(route('admin.penugasan.store', $paket), ['kurir_id' => $kurir->id])->assertRedirect();
    expect($paket->fresh()->status)->toBe('dikirim');

    $this->actingAs($user)->get(route('kurir.tugas.show', $paket))->assertOk()
        ->assertSee('Jalan Melati Nomor 12')->assertSee('081234567893')->assertSee('Rp125.000');
    $this->get(route('kurir.cod.index'))->assertDontSee($paket->no_resi);
    $this->post(route('kurir.tugas.update', $paket), ['hasil' => 'terkirim', 'catatan' => 'Diterima langsung.'])->assertRedirectToRoute('kurir.dashboard');
    expect($paket->fresh()->status)->toBe('terkirim');
    $this->get(route('kurir.tugas.index'))->assertDontSee($paket->no_resi);
    $this->get(route('kurir.tugas.show', $paket))->assertNotFound();
    $this->post(route('kurir.tugas.update', $paket), ['hasil' => 'gagal_kirim', 'catatan' => 'Tidak boleh mengubah status final.'])->assertNotFound();
    $this->get(route('kurir.cod.index'))->assertOk()->assertSee($paket->no_resi)
        ->assertViewHas('totalBelumDisetor', fn ($total) => (int) $total === 125000);
    $this->actingAs($otherUser)->get(route('kurir.cod.index'))->assertDontSee($paket->no_resi)
        ->assertViewHas('totalBelumDisetor', fn ($total) => (int) $total === 0);

    $this->actingAs($admin)->patch(route('admin.setoran.store', $paket))->assertRedirectToRoute('admin.setoran.index');
    $depositAt = $paket->fresh()->disetor_pada->toDateTimeString();
    expect($paket->fresh()->status)->toBe('terkirim')->and($paket->fresh()->disetor_oleh)->toBe($admin->id);
    $this->patch(route('admin.setoran.store', $paket))->assertSessionHasErrors('paket');
    expect($paket->fresh()->disetor_pada->toDateTimeString())->toBe($depositAt);
    $this->actingAs($user)->get(route('kurir.cod.index'))->assertSee($paket->no_resi)->assertSee('Sudah disetor')
        ->assertViewHas('totalBelumDisetor', fn ($total) => (int) $total === 0)
        ->assertViewHas('pakets', fn ($pakets) => $pakets->total() === 1);
    expect($paket->riwayat()->reorder()->orderBy('id')->get()->pluck('status_ke')->all())->toBe(['transit', 'dikirim', 'terkirim']);
});

test('two failed deliveries allow one reassignment then only admin return with courier isolation', function () {
    extract(courierWorkflowFixture());
    $this->actingAs($admin)->patch(route('admin.paket.transit', $paket))->assertRedirect();
    $this->post(route('admin.penugasan.store', $paket), ['kurir_id' => $kurir->id])->assertRedirect();

    $this->actingAs($user)->post(route('kurir.tugas.update', $paket), ['hasil' => 'gagal_kirim', 'catatan' => '   '])->assertSessionHasErrors('catatan');
    expect($paket->fresh()->status)->toBe('dikirim')->and($paket->fresh()->jumlah_gagal)->toBe(0);
    $this->post(route('kurir.tugas.update', $paket), ['hasil' => 'gagal_kirim', 'catatan' => 'Penerima tidak di rumah.'])->assertRedirect();
    expect($paket->fresh()->jumlah_gagal)->toBe(1)->and($paket->fresh()->status)->toBe('gagal_kirim');
    $this->get(route('kurir.tugas.index'))->assertDontSee($paket->no_resi);
    $this->get(route('kurir.tugas.edit', $paket))->assertNotFound();
    $this->patch(route('admin.paket.retur', $paket))->assertForbidden();
    $this->actingAs($admin)->patch(route('admin.paket.retur', $paket))->assertSessionHasErrors('status');
    $this->post(route('admin.penugasan.store', $paket), ['kurir_id' => $otherKurir->id])->assertRedirect();

    $this->actingAs($user)->get(route('kurir.tugas.show', $paket))->assertNotFound();
    $this->post(route('kurir.tugas.update', $paket), ['hasil' => 'terkirim'])->assertNotFound();
    $this->actingAs($otherUser)->get(route('kurir.tugas.show', $paket))->assertOk();
    $this->post(route('kurir.tugas.update', $paket), ['hasil' => 'gagal_kirim', 'catatan' => 'Alamat tidak dapat ditemukan.'])->assertRedirect();
    expect($paket->fresh()->jumlah_gagal)->toBe(2)->and($paket->fresh()->kurir_id)->toBe($otherKurir->id);
    $this->get(route('kurir.cod.index'))->assertDontSee($paket->no_resi);
    $this->actingAs($admin)->post(route('admin.penugasan.store', $paket), ['kurir_id' => $kurir->id])->assertSessionHasErrors('paket');
    $this->patch(route('admin.paket.retur', $paket), ['catatan' => 'Dikembalikan setelah dua kali gagal.'])->assertRedirect();
    expect($paket->fresh()->status)->toBe('retur');
    $this->post(route('admin.penugasan.store', $paket), ['kurir_id' => $kurir->id])->assertSessionHasErrors('paket');
    $history = $paket->riwayat()->reorder()->orderBy('id')->get();
    expect($history->pluck('status_ke')->all())->toBe(['transit', 'dikirim', 'gagal_kirim', 'dikirim', 'gagal_kirim', 'retur']);
    expect($history->where('pelaku_peran', 'kurir')->pluck('user_id')->values()->all())->toBe([$user->id, $otherUser->id]);
    expect($history->where('pelaku_peran', 'kurir')->pluck('catatan')->values()->all())->toBe(['Penerima tidak di rumah.', 'Alamat tidak dapat ditemukan.']);
});

test('admin password reset forces the courier to use the temporary password and change it before work', function () {
    extract(courierWorkflowFixture());
    $this->actingAs($admin)->patch(route('admin.kurir.akun.reset-password', $kurir), [
        'password' => 'Sementara123!', 'password_confirmation' => 'Sementara123!',
    ])->assertRedirectToRoute('admin.kurir.index');
    expect($user->fresh()->wajib_ganti_password)->toBeTrue();
    $this->post(route('logout'));
    $this->post(route('kurir.login.store'), ['kode' => $kurir->kode, 'password' => 'password123'])->assertSessionHasErrors('kode');
    $this->post(route('kurir.login.store'), ['kode' => $kurir->kode, 'password' => 'Sementara123!'])->assertRedirectToRoute('kurir.password.edit');
    $this->get(route('kurir.tugas.index'))->assertRedirectToRoute('kurir.password.edit');
    $this->get(route('kurir.cod.index'))->assertRedirectToRoute('kurir.password.edit');
    $this->get(route('kurir.password.edit'))->assertOk()->assertSee('password sementara');
    $this->patch(route('kurir.password.update'), [
        'current_password' => 'password123', 'password' => 'KurirBaru123!', 'password_confirmation' => 'KurirBaru123!',
    ])->assertSessionHasErrors('current_password');
    expect($user->fresh()->wajib_ganti_password)->toBeTrue();
    $this->patch(route('kurir.password.update'), [
        'current_password' => 'Sementara123!', 'password' => 'KurirBaru123!', 'password_confirmation' => 'KurirBaru123!',
    ])->assertRedirectToRoute('kurir.dashboard');
    expect($user->fresh()->wajib_ganti_password)->toBeFalse()->and(Hash::check('KurirBaru123!', $user->fresh()->password))->toBeTrue();
    $this->get(route('kurir.tugas.index'))->assertOk();
    $this->post(route('logout'))->assertRedirectToRoute('kurir.login');
    $this->assertGuest();
});
