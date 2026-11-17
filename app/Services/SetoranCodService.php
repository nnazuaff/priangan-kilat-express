<?php

namespace App\Services;

use App\Models\Paket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SetoranCodService
{
    public function catat(Paket $paket, User $admin): void
    {
        abort_unless($admin->isAdmin(), 403);
        DB::transaction(function () use ($paket, $admin) {
            $terkunci = Paket::whereKey($paket->id)->lockForUpdate()->firstOrFail();
            if ($terkunci->status !== 'terkirim' || $terkunci->nilai_cod <= 0 || $terkunci->disetor_pada !== null) {
                throw ValidationException::withMessages(['paket' => 'Setoran hanya untuk paket COD Terkirim yang belum disetor.']);
            }
            $terkunci->update(['disetor_pada' => now(), 'disetor_oleh' => $admin->id]);
        }, 5);
    }
}
