<?php

namespace App\Support;

use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class CsvUkk
{
    public static function nama(string $value): string
    {
        return Str::title(Str::lower(preg_replace('/\s+/u', ' ', trim($value))));
    }

    public static function telepon(string $value): string
    {
        if (! preg_match('/^[+0-9()\s.\-]+$/D', $value)) {
            throw new InvalidArgumentException('Telepon mengandung karakter yang tidak valid.');
        }
        $value = preg_replace('/[^0-9]/', '', $value);
        if (str_starts_with($value, '62')) {
            $value = '0'.substr($value, 2);
        } elseif (str_starts_with($value, '8')) {
            $value = '0'.$value;
        }
        if (! preg_match('/^[0-9]{10,15}$/D', $value)) {
            throw new InvalidArgumentException('Telepon harus mempunyai 10–15 digit setelah dirapikan.');
        }

        return $value;
    }

    public static function baca(string $path, array $required): array
    {
        if (! is_readable($path) || filesize($path) > 5 * 1024 * 1024) {
            throw new RuntimeException('Berkas tidak dapat dibaca atau melebihi 5 MB.');
        }
        if (! mb_check_encoding(file_get_contents($path), 'UTF-8')) {
            throw new RuntimeException('CSV harus menggunakan encoding UTF-8.');
        }
        $handle = fopen($path, 'rb');
        try {
            $header = fgetcsv($handle, 0, ',', '"', '');
            if ($header === false || $header === [null]) {
                throw new RuntimeException('CSV kosong.');
            }
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
            $header = array_map(fn ($s) => Str::lower(trim($s)), $header);
            if (count($header) !== count(array_unique($header)) || array_diff($required, $header)) {
                throw new RuntimeException('Header CSV tidak sesuai. Kolom wajib: '.implode(', ', $required).'.');
            }
            $result = [];
            $line = 1;
            while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
                $line++;
                if ($row === [null]) {
                    continue;
                }
                if (count($result) >= 2000) {
                    throw new RuntimeException('Maksimal 2.000 baris per unggahan; pecah berkas untuk impor berikutnya.');
                }
                $valid = count($row) === count($header);
                $result[] = ['baris' => $line, 'data' => $valid ? array_combine($header, array_map('trim', $row)) : null];
            }

            return $result;
        } finally {
            fclose($handle);
        }
    }

    public static function tarifAwal(): array
    {
        $rates = [];
        foreach (self::baca(database_path('data/ukk/Data_Seeder_CSV/master_zona_tarif.csv'), ['zona', 'nama_zona', 'tarif_per_kg']) as $record) {
            $row = $record['data'];
            if (! $row || ! in_array($row['zona'], ['1', '2', '3'], true)
                || isset($rates[$row['zona']]) || ! ctype_digit($row['tarif_per_kg'])
                || (float) $row['tarif_per_kg'] > 2147483647) {
                throw new RuntimeException('CSV tarif awal mengandung zona/tarif yang tidak valid.');
            }
            $rates[(int) $row['zona']] = (int) $row['tarif_per_kg'];
        }
        ksort($rates);
        if (array_keys($rates) !== [1, 2, 3]) {
            throw new RuntimeException('CSV tarif awal harus berisi zona 1, 2, dan 3.');
        }

        return $rates;
    }
}
