<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurir;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KurirController extends Controller
{
    public function index(): View
    {
        $kurirs = Kurir::withCount([
            'paket as paket_dikirim_count' => function ($query) {
                $query->where('status', 'dikirim');
            },
        ])->orderBy('kode')->paginate(10);

        return view('admin.kurir.index', compact('kurirs'));
    }

    public function create(): View
    {
        return view('admin.kurir.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['aktif'] = true;

        Kurir::create($data);

        return redirect()->route('admin.kurir.index')
            ->with('success', 'Data kurir berhasil ditambahkan.');
    }

    public function edit(Kurir $kurir): View
    {
        return view('admin.kurir.edit', compact('kurir'));
    }

    public function update(
        Request $request,
        Kurir $kurir
    ): RedirectResponse {
        $data = $this->validateData($request, $kurir);

        DB::transaction(function () use ($kurir, $data) {
            $terkunci = Kurir::whereKey($kurir->id)->lockForUpdate()->firstOrFail();
            $terkunci->update($data);
            $terkunci->user?->update(['nama' => $data['nama']]);
        }, 5);

        return redirect()->route('admin.kurir.index')
            ->with('success', 'Data kurir berhasil diubah.');
    }

    public function aktifkan(Kurir $kurir): RedirectResponse
    {
        $kurir->update(['aktif' => true]);

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Kurir berhasil diaktifkan kembali.');
    }

    public function nonaktifkan(Kurir $kurir): RedirectResponse
    {
        DB::transaction(function () use ($kurir) {
            $terkunci = Kurir::whereKey($kurir->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $terkunci->paket()
                    ->where('status', 'dikirim')
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'kurir' => 'Kurir masih membawa paket berstatus Dikirim sehingga tidak dapat dinonaktifkan.',
                ]);
            }

            $terkunci->update(['aktif' => false]);
        }, 5);

        return redirect()->route('admin.kurir.index')
            ->with('success', 'Kurir berhasil dinonaktifkan.');
    }

    private function validateData(
        Request $request,
        ?Kurir $kurir = null
    ): array {
        return $request->validate([
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('kurir', 'kode')->ignore($kurir?->id),
            ],
            'nama' => ['required', 'string', 'max:50'],
            'telepon' => [
                'required',
                'string',
                'digits_between:10,15',
            ],
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'kode.max' => 'Kode kurir maksimal 10 karakter.',
            'kode.unique' => 'Kode kurir sudah digunakan.',
            'nama.max' => 'Nama kurir maksimal 50 karakter.',
            'telepon.digits_between' => 'Telepon kurir hanya boleh berisi angka, sepanjang 10–15 digit.',
        ], [
            'kode' => 'Kode kurir',
            'nama' => 'Nama kurir',
            'telepon' => 'Telepon kurir',
        ]);
    }
}
