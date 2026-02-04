<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\BimbinganController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// HALAMAN AWAL
Route::get('/', fn() => view('welcome'));

// DASHBOARD
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
Route::get('/mhs/create', [MhsController::class,'create']);
Route::post('/mhs', [MhsController::class,'store']);
});

// PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// CRUD MAHASISWA (ADMIN)
Route::middleware(['auth','role:admin'])->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('bimbingan', BimbinganController::class);
});

require __DIR__.'/auth.php';
