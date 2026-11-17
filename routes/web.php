<?php

use App\Http\Controllers\Admin\AkunKurirController;
use App\Http\Controllers\Admin\KurirController;
use App\Http\Controllers\Admin\PenugasanController;
use App\Http\Controllers\CekResiController;

use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));
Route::get('/cek-resi', [CekResiController::class, 'index'])->name('cek-resi');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function (Request $request) {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        abort_unless($request->user()->isManajer(), 403);

        return view('dashboard');
    })->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware(EnsureAdmin::class)->group(function () {
        Route::get('/dashboard', [PaketController::class, 'index'])->name('dashboard');

        Route::get('/paket/cek-zona', [PaketController::class, 'cekZona'])->name('paket.cek-zona');
        Route::get('/paket/{paket}/struk', [PaketController::class, 'struk'])->name('paket.struk');
        Route::patch('/paket/{paket}/transit', [PaketController::class, 'transit'])->name('paket.transit');
        Route::patch('/paket/{paket}/retur', [PaketController::class, 'retur'])->name('paket.retur');
        Route::resource('paket', PaketController::class)->only(['index', 'create', 'store', 'show']);

        // Manajemen Data Kurir & Status Aktif
        Route::resource('kurir', KurirController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::patch('/kurir/{kurir}/aktifkan', [KurirController::class, 'aktifkan'])->name('kurir.aktifkan');
        Route::patch('/kurir/{kurir}/nonaktifkan', [KurirController::class, 'nonaktifkan'])->name('kurir.nonaktifkan');

        // Manajemen Akun Login & Reset Password Kurir
        Route::prefix('kurir/{kurir}/akun')->name('kurir.akun.')->group(function () {
            Route::get('/buat', [AkunKurirController::class, 'create'])->name('create');
            Route::post('/', [AkunKurirController::class, 'store'])->name('store');
            Route::get('/reset-password', [AkunKurirController::class, 'editPassword'])->name('edit-password');
            Route::patch('/reset-password', [AkunKurirController::class, 'resetPassword'])->name('reset-password');
        });

        Route::resource('pelanggan', PelangganController::class)->only(['index', 'create', 'store', 'edit', 'update']);

        Route::prefix('penugasan')->name('penugasan.')->group(function () {
            // Daftar paket yang menunggu penugasan.
            Route::get('/', [PenugasanController::class, 'index',])->name('index');
            // Form penugasan paket tertentu.
            Route::get('/{paket}/create', [PenugasanController::class, 'create',])->name('create');
            // Proses penugasan.
            Route::post('/{paket}', [PenugasanController::class, 'store',])->name('store');
        });

    });

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
