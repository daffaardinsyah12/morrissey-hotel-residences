<?php

use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\PaymentController;
use App\Http\Controllers\Staff\ReservationController as StaffReservationController;
use Illuminate\Support\Facades\Route;

// ---- Publik ----
Route::get('/', [HomeController::class, 'index'])->name('home');

// ---- Autentikasi ----
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---- Tamu ----
Route::middleware(['auth', 'role:tamu'])->group(function () {
    Route::get('/reservasi/buat', [ReservationController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi-saya', [ReservationController::class, 'index'])->name('reservasi.saya');
    Route::get('/reservasi-saya/{reservation}', [ReservationController::class, 'show'])->name('reservasi.show');
    Route::post('/reservasi-saya/{reservation}/bayar', [ReservationController::class, 'pay'])->name('reservasi.bayar');
    Route::post('/reservasi-saya/{reservation}/batal', [ReservationController::class, 'cancel'])->name('reservasi.batal');
});

// ---- Staf (admin + resepsionis) ----
Route::middleware(['auth', 'role:admin,resepsionis'])->prefix('staf')->name('staff.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/reservasi', [StaffReservationController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/buat', [StaffReservationController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [StaffReservationController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/{reservation}', [StaffReservationController::class, 'show'])->name('reservasi.show');
    Route::post('/reservasi/{reservation}/konfirmasi', [StaffReservationController::class, 'confirm'])->name('reservasi.konfirmasi');
    Route::post('/reservasi/{reservation}/check-in', [StaffReservationController::class, 'checkIn'])->name('reservasi.checkin');
    Route::post('/reservasi/{reservation}/check-out', [StaffReservationController::class, 'checkOut'])->name('reservasi.checkout');
    Route::post('/reservasi/{reservation}/batal', [StaffReservationController::class, 'cancel'])->name('reservasi.batal');
    Route::post('/reservasi/{reservation}/bayar', [StaffReservationController::class, 'recordPayment'])->name('reservasi.bayar');

    Route::post('/pembayaran/{payment}/verifikasi', [PaymentController::class, 'verify'])->name('pembayaran.verifikasi');
    Route::post('/pembayaran/{payment}/tolak', [PaymentController::class, 'reject'])->name('pembayaran.tolak');

    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [ReportController::class, 'pdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [ReportController::class, 'excel'])->name('laporan.excel');
});

// ---- Admin ----
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('tipe-kamar', RoomTypeController::class)->except('show')->parameters(['tipe-kamar' => 'roomType']);
    Route::resource('kamar', RoomController::class)->except('show')->parameters(['kamar' => 'room']);
    Route::resource('pengguna', UserController::class)->except('show')->parameters(['pengguna' => 'user']);
});
