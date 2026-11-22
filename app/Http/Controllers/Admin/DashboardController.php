<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $filterLama = $request->only(['q', 'status', 'kurir_id', 'dari', 'sampai', 'perlu_verifikasi', 'page']);
        if ($filterLama !== []) {
            return redirect()->route('admin.paket.index', $filterLama);
        }

        return view('admin.dashboard', [
            'perluVerifikasi' => Paket::query()->perluVerifikasi()->count(),
            'siapDitugaskan' => Paket::query()->siapDitugaskan()->count(),
            'transitTertahan' => Paket::query()->transitTertahan()->count(),
            'codBelumDisetor' => Paket::query()->codTerkirim()->whereNull('disetor_pada')->count(),
        ]);
    }
}
