<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ParticipantController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Rute Utama (Halaman Awal)
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role == 'admin' 
            ? redirect()->route('admin.dashboard') 
            : redirect()->route('participant.dashboard');
    }
    return redirect()->route('login');
});

// 2. Rute Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Grup Rute yang Harus Login (@auth)
Route::middleware(['auth'])->group(function () {

    // --- KHUSUS ADMIN ---
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        
        // Manajemen Peserta
        Route::get('/participants', [AdminController::class, 'index'])->name('admin.participants');
        Route::get('/participants/create', [AdminController::class, 'createParticipant'])->name('admin.participants.create');
        Route::post('/participants/store', [AdminController::class, 'storeParticipant'])->name('admin.participants.store');
        Route::get('/participants/print', [AdminController::class, 'printParticipants'])->name('admin.participants.print');
        
        // Menampilkan kartu/QR Code peserta (Statis)
        Route::get('/participants/{id}/show', [AdminController::class, 'showParticipant'])->name('admin.participants.show');

        // CRUD Peserta
        Route::get('/participants/{id}/edit', [AdminController::class, 'editParticipant'])->name('admin.participants.edit');
        Route::put('/participants/{id}', [AdminController::class, 'updateParticipant'])->name('admin.participants.update');
        Route::delete('/participants/{id}', [AdminController::class, 'destroyParticipant'])->name('admin.participants.destroy');
        
        // Profil Admin
        Route::get('/profile', [AdminController::class, 'editProfile'])->name('admin.profile');
        Route::post('/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    });

    // --- KHUSUS PESERTA ---
    Route::middleware('role:peserta')->prefix('participant')->group(function () {
        // Dashboard Utama (Sekarang berisi QR Otomatis)
        Route::get('/dashboard', [ParticipantController::class, 'dashboard'])->name('participant.dashboard');
        
        // Rute AJAX untuk mengupdate QR Code setiap 10 detik tanpa refresh
        Route::get('/get-dynamic-qr', [ParticipantController::class, 'getDynamicQR'])->name('participant.get.dynamic.qr');

        // Riwayat Kehadiran
        Route::get('/history', [ParticipantController::class, 'history'])->name('participant.history');
        
        // Scanner (Opsional, jika peserta masih butuh fitur scan balik)
        Route::get('/scanner', [ParticipantController::class, 'scanner'])->name('participant.scanner');
        Route::post('/scan-proses', [ParticipantController::class, 'scanProses'])->name('participant.scan.proses');

        // Profil Peserta
        Route::get('/profile', [ParticipantController::class, 'editProfile'])->name('participant.profile');
        Route::post('/profile', [ParticipantController::class, 'updateProfile'])->name('participant.profile.update');

        // Rute Absen Manual/Form (Hanya jika dibutuhkan)
        Route::post('/attendance', [ParticipantController::class, 'storeAttendance'])->name('participant.attendance.store');
    });

});