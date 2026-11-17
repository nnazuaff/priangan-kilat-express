<?php

namespace App\Services;

use App\Models\Paket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengirimanService
{
    public function laporkan(Paket $paket, User $pelaku, string $hasil, ?string $catatan): void
    {
        $kurirId = $pelaku->kurir?->id;
        abort_unless($pelaku->isKurir() && $kurirId !== null, 403);

        if (!in_array($hasil, ['terkirim', 'gagal_kirim'], true)) {
            throw ValidationException::withMessages(['hasil' => 'Hasil harus Terkirim atau Gagal Kirim.']);
        }

        if ($hasil === 'gagal_kirim' && trim((string) $catatan) === '') {
            throw ValidationException::withMessages(['catatan' => 'Catatan wajib diisi jika pengiriman gagal.']);
        }

        DB::transaction(function () use ($paket, $pelaku, $kurirId, $hasil, $catatan) {
            $terkunci = Paket::whereKey($paket->id)
                ->where('kurir_id', $kurirId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($terkunci->status !== 'dikirim' || $terkunci->jumlah_gagal >= 2) {
                throw ValidationException::withMessages([
                    'hasil' => 'Paket tidak dapat dilaporkan dari status saat ini.',
                ]);
            }

            $jumlahGagal = $terkunci->jumlah_gagal + ($hasil === 'gagal_kirim' ? 1 : 0);
            $terkunci->update([
                'status' => $hasil,
                'jumlah_gagal' => $jumlahGagal,
            ]);

            $terkunci->riwayat()->create([
                'user_id' => $pelaku->id,
                'kurir_id' => $kurirId,
                'status_dari' => 'dikirim',
                'status_ke' => $hasil,
                'pelaku_peran' => 'kurir',
                'catatan' => $catatan ?? 'Paket diterima oleh penerima.',
            ]);
        }, 5);
    }
}
