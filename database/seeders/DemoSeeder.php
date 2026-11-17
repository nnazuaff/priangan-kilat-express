<?php

namespace Database\Seeders;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use App\Services\BiayaPaketService;
use App\Services\ResiService;
use App\Support\CsvUkk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $records = CsvUkk::baca(database_path('data/ukk/Data_Seeder_CSV/seed_paket_dikirim.csv'), [
            'kode_kurir', 'penerima', 'telepon_penerima', 'alamat_penerima', 'kota_tujuan', 'zona', 'berat_kg', 'layanan',
        ]);
        DB::transaction(function () use ($records) {
            $kurir = Kurir::where('kode', 'KUR-02')->lockForUpdate()->first();
            $pengirim = Pelanggan::orderBy('id')->first();
            $admin = User::where('peran', 'admin')->first();
            if (! $kurir || ! $pengirim || ! $admin) {
                throw new RuntimeException('Jalankan DatabaseSeeder dan impor Data_Awal sebelum DemoSeeder.');
            }
            if (! $kurir->aktif) {
                throw new RuntimeException('KUR-02 tidak aktif. Siapkan Kurir aktif untuk pengujian kapasitas.');
            }
            $jumlah = $kurir->paket()->where('status', 'dikirim')->count();
            if ($jumlah > 20) {
                throw new RuntimeException('KUR-02 sudah melebihi 20 Dikirim; periksa data tanpa menghapus transaksi historis.');
            }
            if (! $kurir->user_id) {
                $user = User::create(['nama' => $kurir->nama, 'email' => null, 'password' => 'DemoKurir123!', 'peran' => 'kurir', 'wajib_ganti_password' => true]);
                $kurir->update(['user_id' => $user->id]);
            } elseif (! $kurir->user?->isKurir()) {
                throw new RuntimeException('Akun yang terhubung ke KUR-02 mempunyai peran yang salah.');
            }
            foreach ($records as $record) {
                if ($jumlah === 20) {
                    break;
                }
                $row = $record['data'];
                if (! $row || $row['kode_kurir'] !== 'KUR-02') {
                    throw new RuntimeException('Fixture demo tidak sesuai kontrak KUR-02.');
                }
                $data = [
                    'penerima_nama' => CsvUkk::nama($row['penerima']),
                    'penerima_telepon' => CsvUkk::telepon($row['telepon_penerima']),
                    'penerima_alamat' => $row['alamat_penerima'],
                    'kota_tujuan' => CsvUkk::nama($row['kota_tujuan']),
                    'zona' => $row['zona'], 'berat_kg' => $row['berat_kg'], 'layanan' => strtolower($row['layanan']),
                ];
                Validator::make($data, [
                    'penerima_nama' => 'required|string|max:100', 'penerima_telepon' => 'required|digits_between:10,15',
                    'penerima_alamat' => 'required|string', 'kota_tujuan' => 'required|string|max:100',
                    'zona' => 'required|integer|in:1,2,3|exists:tarif_zona,zona',
                    'berat_kg' => 'required|numeric|gt:0|decimal:0,2|max:999999.99', 'layanan' => 'required|in:reguler,express',
                ])->validate();
                // Jangan mengubah fixture yang sudah selesai dikirim saat seeder dijalankan ulang.
                if (Paket::where('kurir_id', $kurir->id)->where('penerima_nama', $data['penerima_nama'])
                    ->where('penerima_telepon', $data['penerima_telepon'])->where('penerima_alamat', $data['penerima_alamat'])->exists()) {
                    continue;
                }
                $tarif = TarifZona::findOrFail($data['zona'])->harga_per_kg;
                $biaya = BiayaPaketService::hitung($data['berat_kg'], $data['layanan'], (int) $tarif, 0);
                $sekarang = now();
                $paket = Paket::create($data + $biaya + [
                    'no_resi' => app(ResiService::class)->buat($sekarang->toDateString(), $sekarang->format('ymd')),
                    'tanggal_masuk' => $sekarang->toDateString(), 'pelanggan_id' => $pengirim->id,
                    'kurir_id' => $kurir->id, 'dibuat_oleh' => $admin->id, 'zona_manual' => false,
                    'tarif_per_kg' => $tarif, 'nilai_cod' => 0, 'status' => 'dikirim', 'jumlah_gagal' => 0,
                ]);
                $paket->riwayat()->create([
                    'user_id' => $admin->id, 'kurir_id' => $kurir->id, 'status_ke' => 'dikirim',
                    'pelaku_peran' => 'sistem', 'catatan' => 'Keadaan awal pengujian kapasitas Kurir.',
                ]);
                $jumlah++;
            }
            if ($jumlah !== 20) {
                throw new RuntimeException('Fixture yang belum dipakai tidak cukup untuk menyiapkan tepat 20 Dikirim. Tidak ada transaksi yang dihapus atau direset.');
            }
        }, 5);
    }
}
