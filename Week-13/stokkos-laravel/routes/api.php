<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Middleware\JwtMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Week 11 - Week 13: JWT Auth + File Upload + CORS)
|--------------------------------------------------------------------------
*/

// Public Health & Login API
Route::get('/health', function () {
    return response()->json([
        'status'  => 'ok',
        'service' => 'StokKos Laravel API (Week 13)',
    ], 200);
});

Route::post('/login', [AuthController::class, 'login']);

// Protected API Routes (Memerlukan Authorization: Bearer <token>)
Route::middleware([JwtMiddleware::class])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // CRUD + FormData File Upload:
    // Catatan untuk update dengan file via FormData dari frontend:
    // Frontend dapat mengirim POST /api/barangs/{id} dengan field _method=PUT
    // yang ditangani otomatis oleh method spoofing Laravel.
    Route::apiResource('barangs', BarangController::class);
});
