<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\Master\KategoriPelanggaranController;
use App\Http\Controllers\Master\KelasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SiswaImportController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPageController::class)->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/lupa-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        return response('Dashboard placeholder', 200);
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::prefix('master')->name('master.')->group(function () {
        Route::get('/kategori', [KategoriPelanggaranController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [KategoriPelanggaranController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [KategoriPelanggaranController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [KategoriPelanggaranController::class, 'destroy'])->name('kategori.destroy');

        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
        Route::put('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');
    });

    Route::get('/siswa/import/template', [SiswaImportController::class, 'template'])->name('siswa.import.template');
    Route::post('/siswa/import', [SiswaImportController::class, 'store'])->name('siswa.import');
    Route::resource('siswa', SiswaController::class)->except(['create', 'edit']);
});
