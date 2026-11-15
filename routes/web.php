<?php

use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));
Route::view('/cek-resi', 'cek-resi');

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

        Route::resource('pelanggan', PelangganController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    });

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
