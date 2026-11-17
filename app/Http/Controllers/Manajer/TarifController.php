<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\TarifZona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TarifController extends Controller
{
    public function index(): View
    {
        return view('manajer.tarif.index', ['tarifs' => TarifZona::with('updater')->orderBy('zona')->get()]);
    }

    public function edit(TarifZona $tarif): View
    {
        return view('manajer.tarif.edit', compact('tarif'));
    }

    public function update(Request $request, TarifZona $tarif): RedirectResponse
    {
        $data = $request->validate([
            'harga_per_kg' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ], [
            'harga_per_kg.required' => 'Tarif per kilogram wajib diisi.',
            'harga_per_kg.integer' => 'Tarif harus berupa rupiah bulat.',
            'harga_per_kg.min' => 'Tarif tidak boleh kurang dari Rp0 per kilogram.',
            'harga_per_kg.max' => 'Tarif maksimal Rp2.147.483.647 per kilogram.',
        ]);
        $tarif->update(['harga_per_kg' => $data['harga_per_kg'], 'updated_by' => $request->user()->id]);

        return redirect()->route('manajer.tarif.index')->with('success', 'Tarif Zona '.$tarif->zona.' diperbarui. Tarif baru berlaku untuk transaksi berikutnya.');
    }
}
