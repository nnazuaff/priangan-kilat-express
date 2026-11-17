<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CodKurirController extends Controller
{
    public function index(Request $request): View
    {
        $query = Paket::where('kurir_id', $request->user()->kurir->id)
            ->where('status', 'terkirim')
            ->where('nilai_cod', '>', 0);

        $totalBelumDisetor = (clone $query)->whereNull('disetor_pada')->sum('nilai_cod');
        $pakets = $query->orderBy('tanggal_masuk')->orderBy('id')->paginate(10);

        return view('kurir.cod.index', compact('pakets', 'totalBelumDisetor'));
    }
}
