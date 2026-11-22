<?php

namespace App\Services;

use App\Models\Paket;
use App\Models\TarifZona;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaketService
{
    public function __construct(private PusatWilayahService $wilayah)
    {
    }

    public function buat(array $data, User $pelaku): Paket
    {
        $zonaApi = $this->wilayah->cariZona($data['kota_tujuan']);
        $zonaManual = $zonaApi === null;
        $zona = $zonaApi ?? (isset($data['zona']) ? (int) $data['zona'] : null);

        if (!in_array($zona, [1, 2, 3], true)) {
            throw ValidationException::withMessages([
                'zona' => 'Zona tidak tersedia dari layanan. Pilih zona secara manual untuk melanjutkan.',
            ]);
        }

        return DB::transaction(function () use ($data, $pelaku, $zona, $zonaManual) {
            $tarif = TarifZona::find($zona);

            if (!$tarif || $tarif->harga_per_kg < 0) {
                throw ValidationException::withMessages([
                    'zona' => 'Tarif zona belum tersedia. Tarif harus disiapkan sebelum paket disimpan.',
                ]);
            }

            $nilaiCod = (int) ($data['nilai_cod'] ?? 0);
            $nilaiBarang = isset($data['nilai_barang']) ? (int) $data['nilai_barang'] : null;
            $panjang = $data['panjang_cm'] ?? null;
            $lebar = $data['lebar_cm'] ?? null;
            $tinggi = $data['tinggi_cm'] ?? null;
            $biaya = BiayaPaketService::hitung(
                (string) $data['berat_kg'],
                $data['layanan'],
                (int) $tarif->harga_per_kg,
                $nilaiCod,
                BiayaPaketService::volumeDimensi($panjang, $lebar, $tinggi),
                $nilaiBarang,
            );

            $sekarang = now();
            $tanggal = $sekarang->toDateString();
            $nomorResi = $this->nomorResi($tanggal, $sekarang->format('ymd'));

            $paket = Paket::create([
                'no_resi' => $nomorResi,
                'pelanggan_id' => $data['pelanggan_id'],
                'dibuat_oleh' => $pelaku->id,
                'tanggal_masuk' => $tanggal,
                'penerima_nama' => $data['penerima_nama'],
                'penerima_telepon' => $data['penerima_telepon'],
                'penerima_alamat' => $data['penerima_alamat'],
                'kota_tujuan' => $data['kota_tujuan'],
                'zona' => $zona,
                'zona_manual' => $zonaManual,
                'berat_kg' => $data['berat_kg'],
                'panjang_cm' => $panjang,
                'lebar_cm' => $lebar,
                'tinggi_cm' => $tinggi,
                'berat_tagih' => $biaya['berat_tagih'],
                'perlu_verifikasi' => false,
                'layanan' => $data['layanan'],
                'tarif_per_kg' => $tarif->harga_per_kg,
                'ongkir' => $biaya['ongkir'],
                'nilai_cod' => $nilaiCod,
                'biaya_cod' => $biaya['biaya_cod'],
                'nilai_barang' => $nilaiBarang,
                'biaya_asuransi' => $biaya['biaya_asuransi'],
                'status' => 'diterima',
                'jumlah_gagal' => 0,
            ]);

            $paket->riwayat()->create([
                'user_id' => $pelaku->id,
                'status_dari' => null,
                'status_ke' => 'diterima',
                'pelaku_peran' => 'admin',
                'catatan' => 'Paket diterima di loket.',
                'created_at' => $sekarang,
            ]);

            return $paket;
        }, 5);
    }

    public function ubahStatus(Paket $paket, User $pelaku, string $tujuan, ?string $catatan): void
    {
        DB::transaction(function () use ($paket, $pelaku, $tujuan, $catatan) {
            $terkunci = Paket::whereKey($paket->id)->lockForUpdate()->firstOrFail();
            $boleh = ($tujuan === 'transit' && $terkunci->status === 'diterima')
                || ($tujuan === 'retur' && $terkunci->status === 'gagal_kirim' && $terkunci->jumlah_gagal === 2);

            if (!$boleh) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status ditolak. Transit hanya dari Diterima; Retur hanya setelah dua kali Gagal Kirim. Status final tidak dapat diubah.',
                ]);
            }

            $asal = $terkunci->status;
            $terkunci->update(['status' => $tujuan]);
            $terkunci->riwayat()->create([
                'user_id' => $pelaku->id,
                'status_dari' => $asal,
                'status_ke' => $tujuan,
                'pelaku_peran' => 'admin',
                'catatan' => $catatan ?: ($tujuan === 'transit' ? 'Paket masuk Transit.' : 'Paket dikembalikan setelah dua kali gagal kirim.'),
            ]);
        }, 5);
    }

    private function nomorResi(string $tanggal, string $kodeTanggal): string
    {
        return app(ResiService::class)->buat($tanggal, $kodeTanggal);
    }
}
