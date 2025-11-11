<?php

use App\Http\Controllers\Dashboard\Auth\AuthController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\PermissionController;
use App\Http\Controllers\Dashboard\SettingsController;
use App\Http\Controllers\TranslationController;
use Illuminate\Support\Facades\Route;

// Route alias for 'login' to support Laravel's default middleware expectations
Route::get('/login', function () {
    return redirect()->route('dashboard.login');
})->name('login');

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

        // Roles & Permissions
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);

        // Helpers
        Route::get('/helpers/next-code/{table}', [\App\Http\Controllers\Dashboard\HelperController::class, 'getNextCode'])->name('helpers.next-code');

        // Language switching
        Route::get('/language/{locale}', [\App\Http\Controllers\Dashboard\LanguageController::class, 'switchLanguage'])->name('language.switch');

        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('/settings/upload-logo', [SettingsController::class, 'uploadLogo'])->name('settings.upload-logo');
    });

    // Translation scanning routes
Route::get('/translations/scan', [TranslationController::class, 'scan'])->name('translations.scan');
});
