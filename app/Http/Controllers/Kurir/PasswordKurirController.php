<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasswordKurirController extends Controller
{
    public function edit(): View
    {
        return view('kurir.auth.ganti-password');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ]);

        $request->user()->update([
            'password' => $data['password'],
            'wajib_ganti_password' => false,
        ]);

        $request->session()->regenerate();

        return redirect()
            ->route('kurir.dashboard')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
