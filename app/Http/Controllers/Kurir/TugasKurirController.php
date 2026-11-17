<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Services\PengirimanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TugasKurirController extends Controller
{
    public function index(Request $request): View
    {
        $pakets = Paket::where('kurir_id', $request->user()->kurir->id)
            ->where('status', 'dikirim')
            ->orderBy('tanggal_masuk')
            ->orderBy('id')
            ->paginate(10);

        return view('kurir.tugas.index', compact('pakets'));
    }

    public function show(Request $request, Paket $paket): View
    {
        $paket = $this->tugasMilikKurir($request, $paket);

        return view('kurir.tugas.show', compact('paket'));
    }

    public function edit(Request $request, Paket $paket): View
    {
        $paket = $this->tugasMilikKurir($request, $paket);

        return view('kurir.tugas.hasil', compact('paket'));
    }

    public function update(Request $request, Paket $paket, PengirimanService $service): RedirectResponse
    {
        $paket = $this->tugasMilikKurir($request, $paket);
        $data = $request->validate([
            'hasil' => ['required', Rule::in(['terkirim', 'gagal_kirim'])],
            'catatan' => ['nullable', 'string', 'required_if:hasil,gagal_kirim'],
        ], [
            'hasil.required' => 'Pilih hasil pengiriman.',
            'hasil.in' => 'Hasil harus Terkirim atau Gagal Kirim.',
            'catatan.required_if' => 'Catatan wajib diisi jika pengiriman gagal.',
        ]);

        $service->laporkan($paket, $request->user(), $data['hasil'], $data['catatan'] ?? null);

        return redirect()->route('kurir.dashboard')
            ->with('success', 'Hasil pengiriman berhasil dicatat.');
    }

    private function tugasMilikKurir(Request $request, Paket $paket): Paket
    {
        return Paket::whereKey($paket->id)
            ->where('kurir_id', $request->user()->kurir->id)
            ->where('status', 'dikirim')
            ->firstOrFail();
    }
}
