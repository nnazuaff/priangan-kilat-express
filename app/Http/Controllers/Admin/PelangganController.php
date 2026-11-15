<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(): View
    {
        $pelanggans = Pelanggan::orderBy('nama')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function create(): View
    {
        return view('admin.pelanggan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Pelanggan::create($this->validateData($request));

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan): View
    {
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(
        Request $request,
        Pelanggan $pelanggan
    ): RedirectResponse {
        $pelanggan->update($this->validateData($request));

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diubah.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'telepon' => ['required', 'string', 'digits_between:10,15'],
            'alamat' => ['required', 'string'],
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'nama.string' => 'Nama pelanggan harus berupa teks.',
            'nama.max' => 'Nama pelanggan maksimal 50 karakter.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.string' => 'Nomor telepon harus dikirim sebagai teks.',
            'telepon.digits_between' => 'Nomor telepon hanya boleh berisi angka, antara 10 sampai 15 digit.',
            'alamat.required' => 'Alamat pelanggan wajib diisi.',
            'alamat.string' => 'Alamat pelanggan harus berupa teks.',
        ]);
    }
}
