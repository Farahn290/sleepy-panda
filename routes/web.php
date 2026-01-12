<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserDataController;
use App\Http\Controllers\SleepJournalController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes (Guest only)
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    
    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    
    // Forgot Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot.password');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password.submit');
    
    // Reset Password
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('reset.password.form');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset.password.submit');
});

// Protected Routes (Auth required)
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Data
    Route::get('/dashboard/users', [UserDataController::class, 'index'])->name('dashboard.users');
    Route::get('/dashboard/users/{id}', [UserDataController::class, 'show'])->name('dashboard.user.detail');
    Route::delete('/dashboard/users/{id}', [UserDataController::class, 'destroy'])->name('dashboard.users.destroy');
    Route::post('/dashboard/users/{id}/restore', [UserDataController::class, 'restore'])->name('dashboard.users.restore');
    
    // Sleep Journal
    Route::get('/dashboard/journal/daily', [SleepJournalController::class, 'daily'])->name('dashboard.journal.daily');
    Route::get('/dashboard/journal/weekly', [SleepJournalController::class, 'weekly'])->name('dashboard.journal.weekly');
    Route::get('/dashboard/journal/monthly', [SleepJournalController::class, 'monthly'])->name('dashboard.journal.monthly');
    Route::post('/dashboard/journal/store', [SleepJournalController::class, 'store'])->name('dashboard.journal.store');
});
