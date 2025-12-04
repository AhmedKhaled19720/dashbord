<?php

use App\Http\Controllers\Dashboard\Auth\AuthController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\PermissionController;
use App\Http\Controllers\Dashboard\SettingsController;
use App\Http\Controllers\Dashboard\SocialMediaController;
use App\Http\Controllers\Dashboard\NotificationController;
use App\Http\Controllers\Dashboard\VisitorController;
use App\Http\Controllers\Dashboard\ActivityLogController;
use App\Http\Controllers\Dashboard\MasterDataController;
use App\Http\Controllers\TranslationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect root path to dashboard
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard.home');
    }
    return redirect()->route('dashboard.login');
});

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

        // Social Media (Super Admin only)
        Route::get('/social-media', [SocialMediaController::class, 'index'])->name('social-media.index');
        Route::put('/social-media', [SocialMediaController::class, 'update'])->name('social-media.update');

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.show');
        Route::post('/notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
        Route::get('/notifications/recent', [NotificationController::class, 'getRecent'])->name('notifications.recent');

        // Visitors (Super Admin only)
        Route::get('/visitors', [VisitorController::class, 'index'])->name('visitors.index');
        Route::get('/visitors/{ip}', [VisitorController::class, 'show'])->name('visitors.show');

        // Activity Logs (Super Admin only)
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-logs.show');

        // Master Data (Dynamic CRUD by key)
        Route::prefix('master-data/{key}')->name('master-data.')->group(function () {
            Route::get('/', [MasterDataController::class, 'index'])->name('index');
            Route::get('/create', [MasterDataController::class, 'create'])->name('create');
            Route::post('/', [MasterDataController::class, 'store'])->name('store');
            Route::get('/{masterData}', [MasterDataController::class, 'show'])->name('show');
            Route::get('/{masterData}/edit', [MasterDataController::class, 'edit'])->name('edit');
            Route::put('/{masterData}', [MasterDataController::class, 'update'])->name('update');
            Route::delete('/{masterData}', [MasterDataController::class, 'destroy'])->name('destroy');
        });

        // Services
        Route::resource('services', \App\Http\Controllers\Dashboard\ServiceController::class);
        Route::resource('projects', \App\Http\Controllers\Dashboard\ProjectController::class);
        Route::resource('blogs', \App\Http\Controllers\Dashboard\BlogController::class);
        Route::resource('faqs', \App\Http\Controllers\Dashboard\FaqController::class);
        Route::resource('service-outputs', \App\Http\Controllers\Dashboard\ServiceOutputController::class);
        Route::resource('service-methodology', \App\Http\Controllers\Dashboard\ServiceMethodologyController::class);
        Route::resource('pages', \App\Http\Controllers\Dashboard\PageController::class);
        Route::resource('page-sections', \App\Http\Controllers\Dashboard\PageSectionController::class);
    });

    // Translation scanning routes
Route::get('/translations/scan', [TranslationController::class, 'scan'])->name('translations.scan');
});
