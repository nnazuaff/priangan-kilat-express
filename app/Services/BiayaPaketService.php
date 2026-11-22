<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class BiayaPaketService
{
    // Dimensi ditulis dalam perseratus cm. Hasil perkaliannya berskala 100³.
    public const PEMBAGI_VOLUME = 6000 * 100 ** 3;

    public static function volumeDimensi(?string $panjang, ?string $lebar, ?string $tinggi): ?int
    {
        if ($panjang === null || $lebar === null || $tinggi === null) {
            return null;
        }

        return self::perseratus($panjang) * self::perseratus($lebar) * self::perseratus($tinggi);
    }

    public static function hitung(?string $berat, string $layanan, int $tarif, int $cod, ?int $volume = null, ?int $nilaiBarang = null): array
    {
        if (!in_array($layanan, ['reguler', 'express'], true) || $tarif < 0 || $cod < 0 || $cod > 2147483647) {
            throw ValidationException::withMessages(['biaya' => 'Layanan, tarif atau nilai COD tidak valid.']);
        }
        if ($nilaiBarang !== null && ($nilaiBarang <= 0 || $nilaiBarang > 2147483647)) {
            throw ValidationException::withMessages(['nilai_barang' => 'Nilai barang harus positif dan sesuai kapasitas penyimpanan.']);
        }
        $tagih = null;
        $ongkir = null;
        if ($berat !== null) {
            if (!is_numeric($berat) || (float) $berat <= 0 || (float) $berat > 999999.99) {
                throw ValidationException::withMessages(['berat_kg' => 'Berat harus positif dan sesuai kapasitas penyimpanan.']);
            }
            $beratAktualSkalaVolume = self::perseratus($berat) * intdiv(self::PEMBAGI_VOLUME, 100);
            $dasarTagih = max($beratAktualSkalaVolume, $volume ?? 0);
            $tagih = max(1, intdiv($dasarTagih + self::PEMBAGI_VOLUME - 1, self::PEMBAGI_VOLUME));
            $dasar = $tagih * $tarif;
            $ongkir = $layanan === 'express' ? intdiv($dasar * 3 + 1, 2) : $dasar;
            if ($ongkir > 2147483647) {
                throw ValidationException::withMessages(['berat_kg' => 'Ongkir melampaui kapasitas penyimpanan.']);
            }
        }

        return [
            'berat_tagih' => $tagih,
            'ongkir' => $ongkir,
            'biaya_cod' => $cod > 0 ? max(2000, intdiv($cod * 2 + 99, 100)) : 0,
            'biaya_asuransi' => $nilaiBarang === null ? 0 : intdiv($nilaiBarang + 199, 200),
        ];
    }

    private static function perseratus(string $nilai): int
    {
        return (int) round((float) $nilai * 100);
    }
}
