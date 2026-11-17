<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurir;
use App\Models\Paket;
use App\Services\SetoranCodService;
use Illuminate\Http\Request;

class SetoranCodController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['kurir_id' => 'nullable|integer|exists:kurir,id', 'setoran' => 'nullable|in:belum,sudah,semua']);
        $setoran = $data['setoran'] ?? 'belum';
        $query = Paket::with(['kurir', 'penyetor'])->where('status', 'terkirim')->where('nilai_cod', '>', 0);
        if (! empty($data['kurir_id'])) {
            $query->where('kurir_id', $data['kurir_id']);
        }
        if ($setoran === 'belum') {
            $query->whereNull('disetor_pada');
        }
        if ($setoran === 'sudah') {
            $query->whereNotNull('disetor_pada');
        }
        $total = (clone $query)->sum('nilai_cod');
        $pakets = $query->orderBy('tanggal_masuk')->orderBy('id')->paginate(10)->withQueryString();
        $kurirs = Kurir::orderBy('kode')->get();

        return view('admin.setoran.index', compact('pakets', 'kurirs', 'total', 'setoran'));
    }

    public function store(Request $request, Paket $paket, SetoranCodService $service)
    {
        $service->catat($paket, $request->user());

        return redirect()->route('admin.setoran.index')->with('success', 'Seluruh nilai COD paket '.$paket->no_resi.' berhasil dicatat sudah disetor.');
    }
}
