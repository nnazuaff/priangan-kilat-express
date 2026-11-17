<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurir;
use App\Models\Paket;
use App\Services\PenugasanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenugasanController extends Controller
{
    /**
     * Menampilkan paket yang dapat ditugaskan.
     */
    public function index(): View
    {
        $pakets = Paket::query()
            ->with(['pelanggan', 'kurir'])
            ->where(function ($query) {
                $query
                    ->where('status', 'transit')
                    ->orWhere(function ($query) {
                        $query
                            ->where('status', 'gagal_kirim')
                            ->where('jumlah_gagal', '<', 2);
                    });
            })
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.penugasan.index', compact('pakets'));
    }

    /**
     * Menampilkan formulir penugasan paket.
     */
    public function create(Paket $paket): View
    {
        // Pastikan paket masih memenuhi syarat penugasan.
        abort_unless(
            $paket->status === 'transit'
            || (
                $paket->status === 'gagal_kirim'
                && $paket->jumlah_gagal < 2
            ),
            404
        );

        /*
         * Ambil kurir yang masih aktif.
         *
         * withCount menghitung paket yang masih Dikirim.
         */
        $kurirs = Kurir::query()
            ->where('aktif', true)
            ->withCount([
                'paket as paket_dikirim_count' => function ($query) {
                    $query->where('status', 'dikirim');
                },
            ])
            ->orderBy('kode')
            ->get();

        $paket->load(['pelanggan', 'kurir']);

        return view(
            'admin.penugasan.create',
            compact('paket', 'kurirs')
        );
    }

    /**
     * Memproses penugasan paket.
     */
    public function store(
        Request $request,
        Paket $paket,
        PenugasanService $service
    ): RedirectResponse {
        $data = $request->validate([
            'kurir_id' => [
                'required',
                'integer',
                'exists:kurir,id',
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        // Ambil kurir berdasarkan ID yang telah divalidasi.
        $kurir = Kurir::findOrFail($data['kurir_id']);

        // Business logic dijalankan melalui service.
        $service->tugaskan(
            $paket,
            $kurir,
            $request->user(),
            $data['catatan'] ?? null
        );

        return redirect()
            ->route('admin.paket.show', $paket)
            ->with(
                'success',
                'Paket berhasil ditugaskan kepada ' . $kurir->nama . '.'
            );
    }
}
