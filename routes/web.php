<?php

use App\Http\Controllers\Dashboard\Auth\AuthController;
use App\Http\Controllers\Dashboard\UserController;
use Illuminate\Support\Facades\Route;


// NOTE: We serve the backend under /dashboard to avoid conflicts with public assets
Route::prefix('dashboard')->name('dashboard.')->group(function () {
    // Guest routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    });

    // Authenticated routes
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', function () {
            return view('dashboard.home.index');
        })->name('home');

        Route::resource('users', UserController::class);

        // Profile routes
        Route::get('/profile', [UserController::class, 'profile'])->name('users.profile');
        Route::put('/profile', [UserController::class, 'updateProfile'])->name('users.profile.update');

        // Password reset route (Super Admin only)
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    });
});
