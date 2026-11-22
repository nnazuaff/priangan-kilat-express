<?php

namespace App\Services;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\TarifZona;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class LaporanService
{
    public const STATUS = [
        'diterima' => 'Diterima',
        'transit' => 'Transit',
        'dikirim' => 'Dikirim',
        'terkirim' => 'Terkirim',
        'gagal_kirim' => 'Gagal Kirim',
        'retur' => 'Retur',
    ];

    public function periode(string $mulai, string $selesai): array
    {
        // tanggal_masuk is a fixed DATE, independent of later delivery/settlement dates.
        $paket = Paket::query()
            ->whereDate('tanggal_masuk', '>=', $mulai)
            ->whereDate('tanggal_masuk', '<=', $selesai);
        $counts = (clone $paket)->selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');
        $pengiriman = collect(self::STATUS)->map(fn($label, $status) => [
            'status' => $status,
            'label' => $label,
            'jumlah' => (int) ($counts[$status] ?? 0),
        ])->values();

        // Never turn a missing historical price into zero or recompute from today's tariff.
        $perZona = (clone $paket)->selectRaw('zona, COUNT(*) as jumlah_paket')
            ->selectRaw('SUM(CASE WHEN ongkir IS NOT NULL AND biaya_cod IS NOT NULL THEN CAST(ongkir AS DECIMAL(20,0)) + biaya_cod + biaya_asuransi ELSE NULL END) as pendapatan')
            ->selectRaw('SUM(CASE WHEN ongkir IS NULL OR biaya_cod IS NULL THEN 1 ELSE 0 END) as jumlah_belum_diketahui')
            ->groupBy('zona')->get()->keyBy('zona');
        $pendapatan = TarifZona::orderBy('zona')->get()->map(function ($tarif) use ($perZona) {
            $row = $perZona->get($tarif->zona);

            return [
                'zona' => $tarif->zona,
                'jumlah_paket' => (int) ($row?->jumlah_paket ?? 0),
                'pendapatan' => $row ? ($row->pendapatan === null ? null : (int) $row->pendapatan) : 0,
                'jumlah_belum_diketahui' => (int) ($row?->jumlah_belum_diketahui ?? 0),
            ];
        });

        return compact('pengiriman', 'pendapatan');
    }

    public function performaKurir(string $mulai, string $selesai): Collection
    {
        $mulaiHari = Carbon::parse($mulai)->startOfDay();
        $selesaiHari = Carbon::parse($selesai)->endOfDay();
        $hasil = PaketRiwayat::query()
            ->whereNotNull('kurir_id')
            ->where('pelaku_peran', 'kurir')
            ->where('status_dari', 'dikirim')
            ->whereIn('status_ke', ['terkirim', 'gagal_kirim'])
            ->where('created_at', '>=', $mulaiHari)
            ->where('created_at', '<=', $selesaiHari)
            ->select('kurir_id', 'status_ke')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('kurir_id', 'status_ke')
            ->get()
            ->groupBy('kurir_id');

        return Kurir::orderBy('kode')->get(['id', 'kode', 'nama', 'aktif'])->map(function (Kurir $kurir) use ($hasil) {
            $jumlah = $hasil->get($kurir->id, collect())->pluck('jumlah', 'status_ke');
            $terkirim = (int) $jumlah->get('terkirim', 0);
            $gagal = (int) $jumlah->get('gagal_kirim', 0);
            $percobaan = $terkirim + $gagal;

            return [
                'kode' => $kurir->kode,
                'nama' => $kurir->nama,
                'aktif' => $kurir->aktif,
                'percobaan' => $percobaan,
                'terkirim' => $terkirim,
                'gagal' => $gagal,
                'persen_terkirim' => $percobaan > 0 ? 100 * $terkirim / $percobaan : null,
                'persen_gagal' => $percobaan > 0 ? 100 * $gagal / $percobaan : null,
            ];
        });
    }

    public function cod(): Collection
    {
        // All delivered COD, including inactive or missing couriers, across all dates.
        $totals = Paket::where('status', 'terkirim')
            ->where(fn($query) => $query->where('nilai_cod', '>', 0)->orWhereNull('nilai_cod'))
            ->select('kurir_id')
            ->selectRaw('COUNT(*) as jumlah_paket')
            ->selectRaw('SUM(CASE WHEN disetor_pada IS NULL THEN nilai_cod ELSE 0 END) as belum_disetor')
            ->selectRaw('SUM(CASE WHEN disetor_pada IS NOT NULL THEN nilai_cod ELSE 0 END) as sudah_disetor')
            ->selectRaw('SUM(CASE WHEN disetor_pada IS NULL AND nilai_cod IS NULL THEN 1 ELSE 0 END) as belum_diketahui')
            ->selectRaw('SUM(CASE WHEN disetor_pada IS NOT NULL AND nilai_cod IS NULL THEN 1 ELSE 0 END) as sudah_diketahui')
            ->groupBy('kurir_id')->get()->keyBy(fn($row) => $row->kurir_id ?? 'tanpa_kurir');
        $rows = Kurir::orderBy('kode')->get()->map(fn($kurir) => $this->codRow(
            $kurir->kode,
            $kurir->nama,
            $kurir->aktif,
            $totals->get($kurir->id),
        ));
        if ($totals->has('tanpa_kurir')) {
            $rows->push($this->codRow('—', 'Kurir tidak tercatat', null, $totals->get('tanpa_kurir')));
        }

        return $rows;
    }

    private function codRow(string $kode, string $nama, ?bool $aktif, mixed $total): array
    {
        return [
            'kode' => $kode,
            'nama' => $nama,
            'aktif' => $aktif,
            'jumlah_paket' => (int) ($total?->jumlah_paket ?? 0),
            'belum_disetor' => (int) ($total?->belum_disetor ?? 0),
            'sudah_disetor' => (int) ($total?->sudah_disetor ?? 0),
            'belum_diketahui' => (int) ($total?->belum_diketahui ?? 0),
            'sudah_diketahui' => (int) ($total?->sudah_diketahui ?? 0),
        ];
    }
}
