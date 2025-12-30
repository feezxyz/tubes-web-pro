<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BookingController;

Route::get('/', [MobilController::class, 'landing'])->name('home');

Route::middleware(['guest', 'prevent-back-history'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/booking', [BookingController::class, 'create'])->name('booking');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/keranjang', [BookingController::class, 'history'])->name('booking.history');
});

Route::prefix('admin')->middleware(['is_admin', 'prevent-back-history'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('admin.root');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('mobil', MobilController::class)->names('admin.mobil');

    Route::get('/booking', [AdminBookingController::class, 'index'])->name('admin.booking.index');
    Route::post('/booking/{id}/acc', [AdminBookingController::class, 'approve'])->name('admin.booking.approve');
    Route::post('/booking/{id}/reject', [AdminBookingController::class, 'reject'])->name('admin.booking.reject');
    Route::delete('/booking/{id}', [AdminBookingController::class, 'destroy'])->name('admin.booking.destroy');

    Route::get('/user', [UserController::class, 'index'])->name('admin.user');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('admin.user.destroy');
});
