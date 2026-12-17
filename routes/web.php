<?php

use App\Http\Controllers\Perusahaan\PerusahaanController;
use App\Http\Controllers\Pelamar\PelamarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BidangController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Pengarah otomatis setelah login berdasarkan role
Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'perusahaan' => redirect()->route('perusahaan.dashboard'),
        default => redirect()->route('pelamar.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

// Halaman khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('admin.bidang.index');
    })->name('dashboard');

    Route::resource('bidang', BidangController::class)->except(['create', 'show', 'edit']);
});

// Halaman khusus Perusahaan
Route::middleware(['auth', 'role:perusahaan'])->prefix('perusahaan')->name('perusahaan.')->group(function () {
    Route::get('/dashboard', [PerusahaanController::class, 'index'])->name('dashboard');
    Route::post('/profil', [PerusahaanController::class, 'simpanProfil'])->name('profil');
    Route::post('/lowongan', [PerusahaanController::class, 'storeLowongan'])->name('lowongan.store');
    Route::patch('/lamaran/{lamaran}/status', [PerusahaanController::class, 'updateStatusLamaran'])->name('lamaran.status');
});

// Halaman khusus Pelamar
Route::middleware(['auth', 'role:pelamar'])->prefix('pelamar')->name('pelamar.')->group(function () {
    Route::get('/dashboard', [PelamarController::class, 'index'])->name('dashboard');
    Route::post('/profil', [PelamarController::class, 'simpanProfil'])->name('profil');
    Route::post('/lowongan/{lowongan}/lamar', [PelamarController::class, 'lamar'])->name('lamar');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::view('/api-dashboard', 'api-dashboard')->name('api.dashboard');