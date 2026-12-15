<?php

use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\PresensiController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));

    Route::middleware('guest')->group(function () {
        Route::get('/masuk', [AdminController::class, 'showLogin'])->name('login');
        Route::post('/masuk', [AdminController::class, 'login'])->middleware('throttle:kampus-login');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/keluar', [AdminController::class, 'logout'])->name('logout');

        Route::resource('mahasiswa', MahasiswaController::class)->except('show');
        Route::resource('mata-kuliah', MataKuliahController::class)->except('show')->parameters(['mata-kuliah' => 'mataKuliah']);
        Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
        Route::patch('/presensi/{presensi}', [PresensiController::class, 'update'])->name('presensi.update');
        Route::get('/laporan', [ReportController::class, 'index'])->name('report');
        Route::get('/audit', [AuditController::class, 'index'])->name('audit');
    });
});

Route::fallback(fn () => abort(404));
