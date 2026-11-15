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

            $beratPerseratus = (int) round((float) $data['berat_kg'] * 100);
            $beratTagih = max(1, intdiv($beratPerseratus + 99, 100));
            $ongkirDasar = $beratTagih * (int) $tarif->harga_per_kg;
            $ongkir = $data['layanan'] === 'express'
                ? intdiv($ongkirDasar * 3 + 1, 2)
                : $ongkirDasar;
            $nilaiCod = (int) ($data['nilai_cod'] ?? 0);
            $biayaCod = $nilaiCod > 0 ? max(2000, intdiv($nilaiCod * 2 + 99, 100)) : 0;

            if ($ongkir > 2147483647) {
                throw ValidationException::withMessages([
                    'berat_kg' => 'Ongkir melampaui kapasitas penyimpanan. Periksa kembali berat dan tarif.',
                ]);
            }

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
                'berat_tagih' => $beratTagih,
                'perlu_verifikasi' => false,
                'layanan' => $data['layanan'],
                'tarif_per_kg' => $tarif->harga_per_kg,
                'ongkir' => $ongkir,
                'nilai_cod' => $nilaiCod,
                'biaya_cod' => $biayaCod,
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
        DB::table('resi_harian')->insertOrIgnore(['tanggal' => $tanggal, 'nomor_terakhir' => 0]);
        $harian = DB::table('resi_harian')->where('tanggal', $tanggal)->lockForUpdate()->first();
        $nomor = $harian->nomor_terakhir;

        do {
            $nomor++;
            $resi = sprintf('PKE-%s-%04d', $kodeTanggal, $nomor);
        } while (Paket::where('no_resi', $resi)->exists());

        DB::table('resi_harian')->where('tanggal', $tanggal)->update(['nomor_terakhir' => $nomor]);

        return $resi;
    }
}
