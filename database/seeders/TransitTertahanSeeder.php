<?php

namespace Database\Seeders;

use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use App\Services\BiayaPaketService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TransitTertahanSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $pengirim = Pelanggan::orderBy('id')->first();
            $admin = User::where('peran', 'admin')->first();
            $tarif = TarifZona::where('zona', 1)->first();

            if (! $pengirim || ! $admin || ! $tarif) {
                throw new RuntimeException('Jalankan DatabaseSeeder dan impor Data_Awal sebelum TransitTertahanSeeder.');
            }

            $fixtures = [
                ['no_resi' => 'PKE-DEMO-3D-0001', 'penerima_nama' => 'Demo Transit Empat Hari', 'penerima_telepon' => '081234567801', 'penerima_alamat' => 'Jl. Demo Transit 4 Hari', 'kota_tujuan' => 'Bandung', 'berat_kg' => '1.00', 'hari_transit' => 4],
                ['no_resi' => 'PKE-DEMO-3D-0002', 'penerima_nama' => 'Demo Transit Lima Hari', 'penerima_telepon' => '081234567802', 'penerima_alamat' => 'Jl. Demo Transit 5 Hari', 'kota_tujuan' => 'Bogor', 'berat_kg' => '2.00', 'hari_transit' => 5],
            ];

            foreach ($fixtures as $fixture) {
                $biaya = BiayaPaketService::hitung($fixture['berat_kg'], 'reguler', (int) $tarif->harga_per_kg, 0);

                $paket = Paket::firstOrCreate(
                    ['no_resi' => $fixture['no_resi']],
                    [
                        'pelanggan_id' => $pengirim->id,
                        'zona' => 1,
                        'kurir_id' => null,
                        'dibuat_oleh' => $admin->id,
                        'tanggal_masuk' => now()->subDays($fixture['hari_transit'] + 1)->toDateString(),
                        'penerima_nama' => $fixture['penerima_nama'],
                        'penerima_telepon' => $fixture['penerima_telepon'],
                        'penerima_alamat' => $fixture['penerima_alamat'],
                        'kota_tujuan' => $fixture['kota_tujuan'],
                        'zona_manual' => false,
                        'berat_kg' => $fixture['berat_kg'],
                        'layanan' => 'reguler',
                        'tarif_per_kg' => $tarif->harga_per_kg,
                        'nilai_cod' => 0,
                        'status' => 'transit',
                        'jumlah_gagal' => 0,
                    ] + $biaya
                );

                $waktuTransit = now()->subDays($fixture['hari_transit'])->subHours(2);
                $riwayat = $paket->riwayat()
                    ->where('status_dari', 'diterima')
                    ->where('status_ke', 'transit')
                    ->where('pelaku_peran', 'admin')
                    ->first();

                if ($riwayat) {
                    $riwayat->update([
                        'user_id' => $admin->id,
                        'kurir_id' => null,
                        'created_at' => $waktuTransit,
                        'catatan' => 'Fixture demo: paket masih Transit lebih dari 3 hari.',
                    ]);
                } else {
                    $paket->riwayat()->create([
                        'user_id' => $admin->id,
                        'kurir_id' => null,
                        'status_dari' => 'diterima',
                        'status_ke' => 'transit',
                        'pelaku_peran' => 'admin',
                        'created_at' => $waktuTransit,
                        'catatan' => 'Fixture demo: paket masih Transit lebih dari 3 hari.',
                    ]);
                }
            }
        }, 5);
    }
}
