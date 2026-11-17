<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Kurir;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KurirController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $q = trim($data['q'] ?? '');
        $kurirs = Kurir::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($search) => $search
                ->where('kode', 'like', '%'.$q.'%')->orWhere('nama', 'like', '%'.$q.'%')->orWhere('telepon', 'like', '%'.$q.'%')))
            ->withCount(['paket as paket_dikirim_count' => fn ($query) => $query->where('status', 'dikirim')])
            ->orderBy('kode')->paginate(15)->withQueryString();

        return view('manajer.kurir.index', compact('kurirs', 'q'));
    }
}
