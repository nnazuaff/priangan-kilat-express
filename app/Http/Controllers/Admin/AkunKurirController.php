<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kurir;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AkunKurirController extends Controller
{
    public function create(Kurir $kurir): View
    {
        abort_if($kurir->user_id !== null, 404);

        return view('admin.kurir.akun.create', compact('kurir'));
    }

    public function store(
        Request $request,
        Kurir $kurir
    ): RedirectResponse {
        $data = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        DB::transaction(function () use ($kurir, $data) {
            $terkunci = Kurir::query()
                ->whereKey($kurir->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($terkunci->user_id !== null) {
                throw ValidationException::withMessages([
                    'password' => 'Kurir sudah memiliki akun.',
                ]);
            }

            $user = User::create([
                'nama' => $terkunci->nama,
                'email' => null,
                'password' => $data['password'],
                'peran' => 'kurir',
                'wajib_ganti_password' => true,
            ]);

            $terkunci->update([
                'user_id' => $user->id,
            ]);
        }, 5);

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Akun kurir berhasil dibuat.');
    }

    public function editPassword(Kurir $kurir): View
    {
        abort_if($kurir->user_id === null, 404);

        return view(
            'admin.kurir.akun.reset-password',
            compact('kurir')
        );
    }

    public function resetPassword(
        Request $request,
        Kurir $kurir
    ): RedirectResponse {
        $data = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        DB::transaction(function () use ($kurir, $data) {
            $terkunci = Kurir::query()
                ->whereKey($kurir->id)
                ->lockForUpdate()
                ->firstOrFail();

            $user = $terkunci->user;

            if (!$user || !$user->isKurir()) {
                throw ValidationException::withMessages([
                    'password' => 'Akun kurir tidak ditemukan.',
                ]);
            }

            $user->update([
                'password' => $data['password'],
                'wajib_ganti_password' => true,
            ]);
        }, 5);

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', 'Password kurir berhasil direset.');
    }
}
