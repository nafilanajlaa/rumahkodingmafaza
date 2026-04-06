<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RegistrationController;
use App\Models\Gallery;
use App\Models\Profile;
use App\Models\Program;

// 1. Halaman Public (Bisa diakses siapa saja)
Route::get('/', function () {
    $profile = Profile::first();
    $programs  = Program::where('is_active', true)->get();
    $galleries = Gallery::latest()->get();

    return view('home', compact('profile', 'programs', 'galleries'));
})->name('home');

// Halaman Formulir Pendaftaran (GET)
Route::get('/register', [RegistrationController::class, 'create'])->name('register');

// Proses Simpan Pendaftaran (POST) - yang sudah dibuat sebelumnya
Route::post('/register', [RegistrationController::class, 'store'])->name('registration.store');

// API Cek Status (AJAX)
Route::get('/check-status', [RegistrationController::class, 'checkStatus'])->name('check.status');

// 2. Grup Guest (Hanya bisa diakses jika BELUM login)
Route::middleware('guest')->group(function () {
    // Halaman Form Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Proses Submit Login
    Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
});

// 3. Grup Auth (Hanya bisa diakses jika SUDAH login sebagai Admin)
Route::middleware('auth')->group(function () {

    // Halaman Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route Logout (Penting untuk tombol keluar di sidebar)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Route Kelola Profil (Tentang Kami)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Route CRUD Data Kelas
    Route::resource('programs', ProgramController::class)->except(['show']);

    // Route Kelola Galeri 
    Route::get('/galleries', [GalleryController::class, 'index'])->name('galleries.index');
    Route::post('/galleries', [GalleryController::class, 'store'])->name('galleries.store');
    Route::delete('/galleries/{id}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

    // Route Kelola Pendaftaran (Admin)
    Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::put('/registrations/{id}', [RegistrationController::class, 'update'])->name('registrations.update');
});
