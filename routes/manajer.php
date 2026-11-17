<?php

use App\Http\Controllers\Manajer\KurirController;
use App\Http\Controllers\Manajer\LaporanController;
use App\Http\Controllers\Manajer\PasswordController;
use App\Http\Controllers\Manajer\PelangganController;
use App\Http\Controllers\Manajer\TarifController;
use App\Http\Middleware\EnsureManajer;
use Illuminate\Support\Facades\Route;

Route::prefix('manajer')->name('manajer.')->middleware(['auth', EnsureManajer::class])->group(function () {
    Route::get('/dashboard', [LaporanController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/tarif', [TarifController::class, 'index'])->name('tarif.index');
    Route::get('/tarif/{tarif}/edit', [TarifController::class, 'edit'])->name('tarif.edit');
    Route::patch('/tarif/{tarif}', [TarifController::class, 'update'])->name('tarif.update');
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/kurir', [KurirController::class, 'index'])->name('kurir.index');
    Route::get('/ganti-password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::patch('/ganti-password', [PasswordController::class, 'update'])->name('password.update');
});
