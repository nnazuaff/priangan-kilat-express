<?php

use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));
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
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

        Route::resource('pelanggan', PelangganController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    });

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
