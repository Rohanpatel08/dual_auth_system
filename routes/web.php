<?php
// routes/web.php

use App\Http\Controllers\Auth\CustomerRegisterController;
use App\Http\Controllers\Auth\AdminRegisterController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\EmailVerificationController;
use Illuminate\Support\Facades\Route;

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Customer Registration Routes
Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/register', [CustomerRegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [CustomerRegisterController::class, 'register']);
});

// Admin Registration Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/register', [AdminRegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AdminRegisterController::class, 'register']);

    // Admin Login Routes
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login']);
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});

// Email Verification Routes
Route::prefix('verification')->name('verification.')->group(function () {
    Route::get('/', [EmailVerificationController::class, 'show'])->name('show');
    Route::post('/verify', [EmailVerificationController::class, 'verify'])->name('verify');
    Route::post('/resend', [EmailVerificationController::class, 'resend'])->name('resend');
    Route::get('/success', [EmailVerificationController::class, 'success'])->name('success');
});

// Protected Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});
