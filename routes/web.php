<?php

use App\Http\Controllers\Admin\AkunKurirController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImporCsvController;
use App\Http\Controllers\Admin\KurirController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PenugasanController;
use App\Http\Controllers\Admin\SetoranCodController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CekResiController;
use App\Http\Controllers\Kurir\AuthKurirController;
use App\Http\Controllers\Kurir\CodKurirController;
use App\Http\Controllers\Kurir\PasswordKurirController;
use App\Http\Controllers\Kurir\TugasKurirController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureKurir;
use App\Http\Middleware\EnsurePasswordChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));

Route::get('/cek-resi', [CekResiController::class, 'index'])->name('cek-resi');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store')->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {

    // Pengarah (Dispatcher) Dashboard berdasarkan Role User
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isManajer()) {
            return redirect()->route('manajer.dashboard');
        }

        if ($user->isKurir()) {
            return redirect()->route(
                $user->wajib_ganti_password
                ? 'kurir.password.edit'
                : 'kurir.dashboard'
            );
        }

        abort(403);
    })->name('dashboard');

    // Logout Global
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    require __DIR__ . '/manajer.php';

    Route::prefix('admin')->name('admin.')->middleware(EnsureAdmin::class)->group(function () {
        Route::get('/setoran', [SetoranCodController::class, 'index'])->name('setoran.index');
        Route::patch('/setoran/{paket}', [SetoranCodController::class, 'store'])->name('setoran.store');
        Route::get('/tarif', [TarifController::class, 'index'])->name('tarif.index');
        Route::get('/ganti-password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::patch('/ganti-password', [PasswordController::class, 'update'])->name('password.update');
        Route::get('/impor', [ImporCsvController::class, 'index'])->name('impor.index');
        Route::post('/impor', [ImporCsvController::class, 'store'])->name('impor.store');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Paket (Route spesifik ditaruh sebelum resource)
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

        // Manajemen Data Pelanggan
        Route::resource('pelanggan', PelangganController::class)->only(['index', 'create', 'store', 'edit', 'update']);

        // Penugasan Paket
        Route::prefix('penugasan')->name('penugasan.')->group(function () {
            // Daftar paket yang menunggu penugasan.
            Route::get('/', [PenugasanController::class, 'index'])->name('index');
            // Form penugasan paket tertentu.
            Route::get('/{paket}/create', [PenugasanController::class, 'create'])->name('create');
            // Proses penugasan.
            Route::post('/{paket}', [PenugasanController::class, 'store'])->name('store');
        });
    });
});

Route::prefix('kurir')->name('kurir.')->group(function () {

    // Autentikasi Login Kurir
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthKurirController::class, 'create'])->name('login');
        Route::post('/login', [AuthKurirController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    });

    // Area Kerja Kurir (Wajib Login & Role Kurir)
    Route::middleware(['auth', EnsureKurir::class])->group(function () {
        Route::get('/ganti-password', [PasswordKurirController::class, 'edit'])->name('password.edit');
        Route::patch('/ganti-password', [PasswordKurirController::class, 'update'])->name('password.update');

        // Semua pekerjaan Kurir wajib melewati login, peran, dan ganti password.
        Route::middleware(EnsurePasswordChanged::class)->group(function () {
            Route::get('/dashboard', [TugasKurirController::class, 'index'])->name('dashboard');
            Route::get('/tugas', [TugasKurirController::class, 'index'])->name('tugas.index');
            Route::get('/tugas/{paket}', [TugasKurirController::class, 'show'])->name('tugas.show');
            Route::get('/tugas/{paket}/hasil', [TugasKurirController::class, 'edit'])->name('tugas.edit');
            Route::post('/tugas/{paket}/hasil', [TugasKurirController::class, 'update'])->name('tugas.update');
            Route::get('/cod', [CodKurirController::class, 'index'])->name('cod.index');
        });
    });
});
