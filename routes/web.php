<?php

use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Публичные маршруты
Route::get('/', [PerformanceController::class, 'index'])->name('home');
Route::get('/performances/{performance}', [PerformanceController::class, 'show'])->name('performances.show');

// Защищённые маршруты (только для авторизованных)
Route::middleware(['auth'])->group(function () {
    Route::post('/performances/{performance}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Административные маршруты
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('performances', App\Http\Controllers\Admin\PerformanceController::class)->except('show');
    Route::get('bookings', [App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::post('bookings/{booking}/cancel', [App\Http\Controllers\Admin\BookingController::class, 'cancel'])->name('bookings.cancel');
});

require __DIR__.'/auth.php';
