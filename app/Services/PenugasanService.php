<?php

namespace App\Services;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenugasanService
{
    // Kapasitas maksimal paket berstatus Dikirim per kurir.
    private const MAX_PAKET = 20;

    /**
     * Menugaskan paket Transit atau mengirim ulang paket Gagal Kirim.
     */
    public function tugaskan(
        Paket $paket,
        Kurir $kurir,
        User $admin,
        ?string $catatan = null
    ): void {
        DB::transaction(function () use ($paket, $kurir, $admin, $catatan) {
            /*
             * Kunci data kurir.
             *
             * Pada database yang mendukung row-level locking,
             * ini membantu mencegah dua penugasan bersamaan
             * melewati batas kapasitas.
             */
            $kurirTerkunci = Kurir::query()
                ->whereKey($kurir->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Kurir nonaktif tidak boleh menerima paket.
             */
            if (!$kurirTerkunci->aktif) {
                throw ValidationException::withMessages([
                    'kurir_id' => 'Kurir tidak aktif dan tidak dapat menerima penugasan.',
                ]);
            }

            /*
             * Kunci paket dan ambil status terbaru.
             *
             * Jangan menggunakan status dari model lama,
             * karena status mungkin sudah berubah.
             */
            $paketTerkunci = Paket::query()
                ->whereKey($paket->id)
                ->lockForUpdate()
                ->firstOrFail();

            $status = $paketTerkunci->status;

            $bolehDitugaskan =
                $status === 'transit'
                || (
                    $status === 'gagal_kirim'
                    && $paketTerkunci->jumlah_gagal < 2
                );

            /*
             * Tolak penugasan dari status yang tidak diperbolehkan.
             */
            if (!$bolehDitugaskan) {
                throw ValidationException::withMessages([
                    'paket' => 'Paket tidak dapat ditugaskan dari status saat ini.',
                ]);
            }

            /*
             * Hitung hanya paket yang masih berstatus Dikirim.
             *
             * Paket Terkirim, Gagal Kirim, dan Retur
             * tidak menggunakan kapasitas aktif kurir.
             */
            $jumlahPaket = $kurirTerkunci->paket()
                ->where('status', 'dikirim')
                ->count();

            if ($jumlahPaket >= self::MAX_PAKET) {
                throw ValidationException::withMessages([
                    'kurir_id' => 'Kurir sudah mencapai batas maksimal 20 paket.',
                ]);
            }

            /*
             * Simpan status sebelumnya untuk riwayat.
             */
            $statusSebelumnya = $paketTerkunci->status;

            /*
             * Penugasan otomatis mengubah status menjadi Dikirim.
             *
             * kurir_id dan status diperbarui bersamaan.
             */
            $paketTerkunci->update([
                'kurir_id' => $kurirTerkunci->id,
                'status' => 'dikirim',
            ]);

            /*
             * Tentukan catatan default.
             */
            $catatanDefault = $statusSebelumnya === 'transit'
                ? 'Paket ditugaskan kepada kurir.'
                : 'Paket ditugaskan ulang setelah gagal kirim.';

            /*
             * Catat perubahan status.
             */
            $paketTerkunci->riwayat()->create([
                'user_id' => $admin->id,
                'kurir_id' => $kurirTerkunci->id,
                'status_dari' => $statusSebelumnya,
                'status_ke' => 'dikirim',
                'pelaku_peran' => 'admin',
                'catatan' => $catatan ?: $catatanDefault,
            ]);

        }, 5);
    }
}
