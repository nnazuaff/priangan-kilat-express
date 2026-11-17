<?php

namespace App\Services;

use App\Models\Paket;
use Illuminate\Support\Facades\DB;

class ResiService
{
    public function buat(string $tanggal, string $kodeTanggal): string
    {
        return DB::transaction(function () use ($tanggal, $kodeTanggal) {
            DB::table('resi_harian')->insertOrIgnore(['tanggal' => $tanggal, 'nomor_terakhir' => 0]);
            $nomor = DB::table('resi_harian')->where('tanggal', $tanggal)->lockForUpdate()->first()->nomor_terakhir;
            do {
                $nomor++;
                $resi = sprintf('PKE-%s-%04d', $kodeTanggal, $nomor);
            } while (Paket::where('no_resi', $resi)->exists());
            DB::table('resi_harian')->where('tanggal', $tanggal)->update(['nomor_terakhir' => $nomor]);

            return $resi;
        }, 5);
    }
}
