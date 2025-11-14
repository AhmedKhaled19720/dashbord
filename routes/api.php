<?php

use App\Http\Controllers\Api\VisitorApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API routes (no authentication required)
Route::prefix('v1')->group(function () {
    // Health check
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'timestamp' => now()->toIso8601String(),
        ]);
    });

    // Visitor statistics API (public - can be protected later)
    Route::get('/visitors/stats', [VisitorApiController::class, 'stats']);
    Route::get('/visitors', [VisitorApiController::class, 'index']);
    Route::get('/visitors/{ip}', [VisitorApiController::class, 'show']);
});

// Protected API routes (require API key or authentication)
Route::prefix('v1')->middleware(['api'])->group(function () {
    // Add protected routes here if needed
});

