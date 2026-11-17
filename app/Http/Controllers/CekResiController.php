<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CekResiController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'resi' => ['nullable', 'string', 'max:20'],
        ]);

        $resi = trim($data['resi'] ?? '');
        $dicari = $resi !== '';
        $hasil = null;

        if ($dicari) {
            $paket = Paket::where('no_resi', $resi)->first();

            if ($paket) {
                $labels = [
                    'diterima' => 'Diterima',
                    'transit' => 'Transit',
                    'dikirim' => 'Dikirim',
                    'terkirim' => 'Terkirim',
                    'gagal_kirim' => 'Gagal Kirim',
                    'retur' => 'Retur',
                ];

                $telepon = (string) $paket->penerima_telepon;
                $teleponSamar = strlen($telepon) >= 10
                    ? substr($telepon, 0, 4) . str_repeat('*', strlen($telepon) - 7) . substr($telepon, -3)
                    : str_repeat('*', max(3, strlen($telepon)));

                $riwayat = $paket->riwayat()
                    ->reorder()
                    ->orderBy('created_at')
                    ->orderBy('id')
                    ->get()
                    ->map(fn($r) => [
                        'waktu' => $r->created_at->format('d/m/Y H:i'),
                        'status' => $labels[$r->status_ke] ?? $r->status_ke,
                        'catatan' => $r->catatan ?: '—',
                    ])
                    ->all();

                $hasil = [
                    'nomor_resi' => $paket->no_resi,
                    'status' => $paket->status,
                    'status_label' => $labels[$paket->status] ?? $paket->status,
                    'status_badge_class' => $paket->status_badge_class,
                    'telepon_samar' => $teleponSamar,
                    'riwayat' => $riwayat,
                ];
            }
        }

        return view('cek-resi', compact('resi', 'dicari', 'hasil'));
    }
}
