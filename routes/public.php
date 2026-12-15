<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/program-studi', [PageController::class, 'programs'])->name('programs');
Route::get('/fasilitas', [PageController::class, 'facilities'])->name('facilities');
Route::get('/admisi', [PageController::class, 'admission'])->name('admission');
Route::get('/dosen', [PageController::class, 'lecturers'])->name('lecturers');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:kampus-login');
});

Route::middleware(['auth', 'role:mahasiswa,dosen'])->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/kehadiran/{kode}', [DashboardController::class, 'kehadiran'])->name('dashboard.kehadiran');
    Route::get('/dashboard/kelas/{kode}', [DashboardController::class, 'kelas'])->name('dashboard.kelas');
    Route::get('/dashboard/kelas/{kode}/pertemuan/{ke}', [DashboardController::class, 'pertemuan'])->whereNumber('ke')->name('dashboard.pertemuan');
    Route::post('/dashboard/kelas/{kode}/pertemuan/{ke}', [DashboardController::class, 'simpan'])->whereNumber('ke')->middleware('throttle:kampus-checkout')->name('dashboard.simpan');
});

Route::fallback(fn () => abort(404));
