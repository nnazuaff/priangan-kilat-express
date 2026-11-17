<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $q = trim($data['q'] ?? '');
        $pelanggans = Pelanggan::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($search) => $search
                ->where('nama', 'like', '%'.$q.'%')->orWhere('telepon', 'like', '%'.$q.'%')->orWhere('alamat', 'like', '%'.$q.'%')))
            ->orderBy('nama')->orderBy('id')->paginate(15)->withQueryString();

        return view('manajer.pelanggan.index', compact('pelanggans', 'q'));
    }
}
