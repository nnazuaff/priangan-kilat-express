<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use App\Models\Kurir;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthKurirController extends Controller
{
    public function create(): View
    {
        return view('kurir.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $kurir = Kurir::query()
            ->where('kode', $data['kode'])
            ->first();

        if (
            ! $kurir ||
            ! $kurir->user_id ||
            ! Auth::attempt([
                'id' => $kurir->user_id,
                'peran' => 'kurir',
                'password' => $data['password'],
            ])
        ) {
            return back()->withErrors([
                'kode' => 'Kode kurir atau password salah, atau akun tidak aktif.',
            ])->onlyInput('kode');
        }

        $request->session()->regenerate();

        if ($request->user()->wajib_ganti_password) {
            return redirect()->route('kurir.password.edit');
        }

        return redirect()->route('kurir.dashboard');
    }
}
