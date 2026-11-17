<?php

namespace Database\Seeders;

use App\Models\TarifZona;
use App\Models\User;
use App\Support\CsvUkk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama' => 'Rani',
                'password' => Hash::make('password123'),
                'peran' => 'admin',
                'wajib_ganti_password' => false,
            ]
        );

        User::firstOrCreate(
            ['email' => 'manajer@gmail.com'],
            [
                'nama' => 'Pak Dedi',
                'password' => Hash::make('password123'),
                'peran' => 'manajer',
                'wajib_ganti_password' => false,
            ]
        );

        foreach (CsvUkk::tarifAwal() as $zona => $harga) {
            TarifZona::firstOrCreate(
                ['zona' => $zona],
                ['harga_per_kg' => $harga]
            );
        }
    }
}
