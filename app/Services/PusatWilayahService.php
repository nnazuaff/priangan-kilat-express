<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

class PusatWilayahService
{
    public function cariBanyak(array $kota): array
    {
        $url = rtrim((string) config('services.pusat_wilayah.url'), '/');
        $key = (string) config('services.pusat_wilayah.api_key');
        $hasil = array_fill_keys(array_keys($kota), null);
        if ($key === '' || ! filter_var($url, FILTER_VALIDATE_URL)
            || ! in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true) || $kota === []) {
            return $hasil;
        }
        try {
            $responses = Http::pool(function (Pool $pool) use ($kota, $url, $key) {
                foreach ($kota as $id => $nama) {
                    $pool->as($id)->acceptJson()->withHeaders(['X-API-Key' => $key])
                        ->withoutRedirecting()->connectTimeout(2)->timeout(5)->get($url.'/wilayah', ['kota' => $nama]);
                }
            });
            foreach ($responses as $id => $response) {
                if ($response instanceof Response && $response->successful()) {
                    $zona = $response->json('zona');
                    $hasil[$id] = is_int($zona) && in_array($zona, [1, 2, 3], true) ? $zona : null;
                }
            }
        } catch (ConnectionException|InvalidArgumentException) {
            return $hasil;
        }

        return $hasil;
    }

    public function cariZona(string $kota): ?int
    {
        $url = rtrim((string) config('services.pusat_wilayah.url'), '/');
        $key = (string) config('services.pusat_wilayah.api_key');

        if (
            $key === '' || ! filter_var($url, FILTER_VALIDATE_URL)
            || ! in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)
        ) {
            return null;
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['X-API-Key' => $key])
                ->withoutRedirecting()
                ->connectTimeout(2)
                ->timeout(10)
                ->get($url.'/wilayah', ['kota' => trim($kota)]);
        } catch (ConnectionException|InvalidArgumentException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $zona = $response->json('zona');

        return is_int($zona) && in_array($zona, [1, 2, 3], true) ? $zona : null;
    }
}
