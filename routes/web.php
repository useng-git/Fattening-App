<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DombaController;
use App\Http\Controllers\RekamBobotController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    // Jika sudah login, redirect ke dashboard
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

// Auth routes (from Breeze)
require __DIR__.'/auth.php';

// Protected routes (Untuk semua user yang sudah login)
Route::middleware(['auth'])->group(function () {
    // Dashboard utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Domba
    Route::resource('domba', DombaController::class);
    Route::get('/laporan', [DombaController::class, 'laporan'])->name('domba.laporan');
    
    // Rekam Bobot
    Route::prefix('domba/{domba}')->group(function () {
        Route::resource('rekam-bobot', RekamBobotController::class)->except(['index', 'show']);
    });
});

// Admin-only routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::resource('users', UserController::class);
    
    // Custom user routes
    Route::get('users/trashed', [UserController::class, 'trashed'])->name('users.trashed');
    Route::put('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::delete('users/{id}/force-delete', [UserController::class, 'forceDelete'])->name('users.force-delete');
    Route::put('users/{user}/password', [UserController::class, 'updatePassword'])->name('users.update-password');
});

// Redirect authenticated users away from login
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('welcome');
    })->name('login');
});