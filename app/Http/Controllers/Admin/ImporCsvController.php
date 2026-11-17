<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ImporCsvService;
use Illuminate\Http\Request;

class ImporCsvController extends Controller
{
    public function index()
    {
        return view('admin.impor.index');
    }

    public function store(Request $request, ImporCsvService $service)
    {
        $request->validate([
            'kurir_csv' => 'required|file|extensions:csv|max:5120',
            'pelanggan_csv' => 'required|file|extensions:csv|max:5120',
            'paket_csv' => 'required|file|extensions:csv|max:5120',
            'zona_manual' => 'sometimes|array',
            'zona_manual.*' => 'nullable|integer|in:1,2,3',
        ]);
        $hasil = $service->impor($request->file('kurir_csv'), $request->file('pelanggan_csv'), $request->file('paket_csv'), $request->user(), $request->input('zona_manual', []));

        return redirect()->route('admin.impor.index')->with('hasil_impor', $hasil);
    }
}
