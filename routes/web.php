<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\VirtualTryOnController;
use Illuminate\Support\Facades\Route;

// ===== Public pages =====
Route::get('/', fn () => view('home'))->name('home');
Route::get('/layanan', function () {
    $grouped = \App\Models\Service::orderBy('id')->get()->groupBy('subcategory');
    return view('services', compact('grouped'));
})->name('services');

// ===== Guest (auth) pages =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== Authenticated user pages =====
Route::middleware('auth')->group(function () {
    Route::get('/reservasi', [ReservationController::class, 'index'])->name('reservations');
    Route::get('/reservasi-slot-tersedia', [ReservationController::class, 'availableSlots'])->name('reservation.slots');
    Route::get('/reservasi/buat', [ReservationController::class, 'create'])->name('reservation.create');
    Route::post('/reservasi/buat', [ReservationController::class, 'store'])->name('reservation.store');
    Route::get('/reservasi/{reservation}', [ReservationController::class, 'show'])->name('reservation.detail');
    Route::get('/reservasi/{reservation}/foto-tryon', [ReservationController::class, 'tryonImage'])->name('reservation.tryon-image');
    Route::get('/reservasi/{reservation}/ubah-jadwal', [ReservationController::class, 'editSchedule'])->name('reservation.reschedule');
    Route::put('/reservasi/{reservation}/ubah-jadwal', [ReservationController::class, 'updateSchedule'])->name('reservation.reschedule.update');
    Route::delete('/reservasi/{reservation}', [ReservationController::class, 'cancel'])->name('reservation.cancel');

    Route::get('/virtual-tryon', [VirtualTryOnController::class, 'index'])->name('virtual-tryon');
    Route::post('/virtual-tryon', [VirtualTryOnController::class, 'proses'])->middleware('throttle:tryon')->name('tryon.proses');
    Route::whereUuid('token')->group(function () {
        Route::get('/virtual-tryon/hasil/{token}', [VirtualTryOnController::class, 'hasil'])->name('tryon.hasil');
        Route::get('/virtual-tryon/gambar/{token}/{jenis}', [VirtualTryOnController::class, 'gambar'])->whereIn('jenis', ['asli', 'hasil'])->name('tryon.gambar');
        Route::get('/virtual-tryon/unduh/{token}', [VirtualTryOnController::class, 'unduh'])->name('tryon.unduh');
        Route::delete('/virtual-tryon/{token}', [VirtualTryOnController::class, 'hapus'])->name('tryon.hapus');
    });

    Route::get('/akun', [AccountController::class, 'edit'])->name('account');
    Route::put('/akun/profil', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::put('/akun/password', [AccountController::class, 'updatePassword'])->name('account.password');
});

// ===== Admin pages =====
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/reservasi/{reservation}', [AdminController::class, 'show'])->name('reservation.detail');
    Route::put('/reservasi/{reservation}/status', [AdminController::class, 'updateStatus'])->name('reservation.status');
    Route::put('/reservasi/{reservation}/selesai-lebih-awal', [AdminController::class, 'finishEarly'])->name('reservation.finish-early');
    Route::get('/akun', [AdminController::class, 'account'])->name('account');
    Route::put('/akun/profil', [AdminController::class, 'updateProfile'])->name('account.profile');
    Route::put('/akun/password', [AdminController::class, 'updatePassword'])->name('account.password');
});
