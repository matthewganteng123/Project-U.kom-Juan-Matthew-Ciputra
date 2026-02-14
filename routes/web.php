<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserDashboardController;


Route::get('/', function () {
    return redirect()->route('login');
});

// Route Dashboard sekarang memanggil DashboardController
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/settings', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/settings', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ... (route admin lainnya)

Route::get('/userdashboard', [UserDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('userdashboard');

// Halaman daftar buku
Route::get('/lihat_buku', [BukuController::class, 'index'])->name('buku.index');

// Tambah buku
Route::get('/tambah_buku', [BukuController::class, 'create'])->name('buku.create');
Route::post('/simpan_buku', [BukuController::class, 'store'])->name('buku.store');

// Edit buku
Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');

// Hapus buku
Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');

//anggota
Route::get('/lihat_anggota', [AnggotaController::class, 'index'])->name('anggota.index');

// Tambah anggota
Route::get('/tambah_anggota', [AnggotaController::class, 'create'])->name('anggota.create');
Route::post('/simpan_anggota', [AnggotaController::class, 'store'])->name('anggota.store');

// Edit anggota
Route::get('/anggota/{id}/edit', [AnggotaController::class, 'edit'])->name('anggota.edit');
Route::put('/anggota/{id}', [AnggotaController::class, 'update'])->name('anggota.update');

// Hapus buku
Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');

//Halaman daftar buku
Route::get('/lihat_peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');

// Tambah buku
Route::get('/tambah_peminjaman', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/simpan_peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');

// Edit buku
Route::get('/peminjaman/{id}/edit', [PeminjamanController::class, 'edit'])->name('peminjaman.edit');
Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');

// Hapus buku
Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');

