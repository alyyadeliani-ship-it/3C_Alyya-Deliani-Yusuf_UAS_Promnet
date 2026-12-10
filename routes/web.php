<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PackageController as CustomerPackageController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;


// ========================================
// HALAMAN UTAMA
// ========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ========================================
// AUTHENTICATION
// ========================================

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ========================================
// CUSTOMER
// ========================================

Route::middleware('customer')->group(function () {

    // Paket foto
    Route::get('/reservasi/paket', [CustomerPackageController::class, 'index'])
        ->name('packages.index');

    Route::get('/reservasi/paket/{package}', [CustomerPackageController::class, 'show'])
        ->name('packages.show');

    // Reservasi
    Route::get('/my-bookings', [BookingController::class, 'index'])
        ->name('bookings.index');

    Route::get('/packages/{package}/bookings/create', [BookingController::class, 'create'])
        ->name('bookings.create');

    Route::post('/packages/{package}/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    Route::get('/my-bookings/{booking}', [BookingController::class, 'show'])
        ->name('bookings.show');

    Route::patch('/my-bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('bookings.cancel');

    // Upload bukti pembayaran
    Route::post('/payments/{payment}/proof', [PaymentController::class, 'uploadProof'])
        ->name('payments.uploadProof');
});


// ========================================
// ADMIN
// ========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Kategori
        Route::resource('categories', CategoryController::class);

        // Paket foto
        Route::resource('packages', PackageController::class);

        // Reservasi
        Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');

        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])
            ->name('bookings.show');

        Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])
            ->name('bookings.updateStatus');

        Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])
            ->name('bookings.destroy');

        // Galeri
        Route::resource('galleries', GalleryController::class);

        // Pembayaran
        Route::get('/payments', [AdminPaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])
            ->name('payments.show');

        Route::patch('/payments/{payment}/status', [AdminPaymentController::class, 'updateStatus'])
            ->name('payments.updateStatus');

    });
