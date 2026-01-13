<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KonsumenController;

// Halaman Utama Konsumen
Route::get('/', [KonsumenController::class, 'index'])->name('home');

Route::prefix('guest')->group(function () {
    Route::get('/rooms', [KonsumenController::class, 'rooms'])->name('rooms');
    Route::get('/facilities', [KonsumenController::class, 'facilities'])->name('facilities');
    Route::get('/booking', [KonsumenController::class, 'booking'])->name('booking');
    Route::get('/history', [KonsumenController::class, 'history'])->name('history');
});

// Halaman Admin
Route::prefix('admin')->group(function () {
    Route::get('/login', function () { return view('admin.login'); })->name('admin.login');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/manage-rooms', [AdminController::class, 'manageRooms'])->name('admin.rooms');
    Route::get('/manage-facilities', [AdminController::class, 'manageFacilities'])->name('admin.facilities');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('admin.transactions');
});