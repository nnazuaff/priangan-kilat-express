<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request, LaporanService $laporan): View
    {
        $tanggal = $request->validate([
            'mulai' => ['nullable', 'date_format:Y-m-d'],
            'selesai' => ['nullable', 'date_format:Y-m-d'],
        ], ['date_format' => 'Tanggal harus menggunakan format tahun-bulan-tanggal.']);
        $mulai = $tanggal['mulai'] ?? now()->startOfMonth()->toDateString();
        $selesai = $tanggal['selesai'] ?? now()->toDateString();
        if ($selesai < $mulai) {
            throw ValidationException::withMessages([
                'selesai' => 'Tanggal akhir harus sama dengan atau setelah tanggal awal.',
            ]);
        }

        return view('manajer.laporan.index', array_merge(
            compact('mulai', 'selesai'),
            $laporan->periode($mulai, $selesai),
            ['cod' => $laporan->cod(), 'performa' => $laporan->performaKurir($mulai, $selesai)],
        ));
    }
}
