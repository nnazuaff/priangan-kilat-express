<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class BiayaPaketService
{
    public static function hitung(?string $berat, string $layanan, int $tarif, int $cod): array
    {
        if (! in_array($layanan, ['reguler', 'express'], true) || $tarif < 0 || $cod < 0 || $cod > 2147483647) {
            throw ValidationException::withMessages(['biaya' => 'Layanan, tarif atau nilai COD tidak valid.']);
        }
        $tagih = null;
        $ongkir = null;
        if ($berat !== null) {
            if (! is_numeric($berat) || (float) $berat <= 0 || (float) $berat > 999999.99) {
                throw ValidationException::withMessages(['berat_kg' => 'Berat harus positif dan sesuai kapasitas penyimpanan.']);
            }
            $tagih = max(1, intdiv((int) round((float) $berat * 100) + 99, 100));
            $dasar = $tagih * $tarif;
            $ongkir = $layanan === 'express' ? intdiv($dasar * 3 + 1, 2) : $dasar;
            if ($ongkir > 2147483647) {
                throw ValidationException::withMessages(['berat_kg' => 'Ongkir melampaui kapasitas penyimpanan.']);
            }
        }

        return ['berat_tagih' => $tagih, 'ongkir' => $ongkir, 'biaya_cod' => $cod > 0 ? max(2000, intdiv($cod * 2 + 99, 100)) : 0];
    }
}
