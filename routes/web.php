<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TourismController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama dan aksi antrean yang dilindungi autentikasi
Route::middleware('auth')->group(function () {
    Route::get('/', [TourismController::class, 'index'])->name('tourism.index');
    Route::post('/queue/enqueue', [TourismController::class, 'enqueue'])->name('tourism.enqueue');
    
    // Aksi ACC (Setujui) dan Reject (Tolak) Antrean untuk Admin
    Route::post('/queue/accept', [TourismController::class, 'acceptQueue'])->name('tourism.accept');
    Route::post('/queue/reject', [TourismController::class, 'rejectQueue'])->name('tourism.reject');
    Route::post('/queue/clear', [TourismController::class, 'clearQueue'])->name('tourism.clear');

    // CRUD Destinasi Wisata untuk Admin
    Route::post('/destinations', [TourismController::class, 'store'])->name('destinations.store');
    Route::put('/destinations/{id}', [TourismController::class, 'update'])->name('destinations.update');
    Route::delete('/destinations/{id}', [TourismController::class, 'destroy'])->name('destinations.destroy');
});

// Route Autentikasi (Terbuka untuk umum/guest)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
