<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Middleware\JwtMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Week 11: JWT Authentication Architecture - Slide 11 & 14)
|--------------------------------------------------------------------------
*/

// 1. PUBLIC ROUTE: Login API (Task 01 - Slide 13)
Route::post('/login', [AuthController::class, 'login']);

// 2. PROTECTED ROUTES: Dilindungi oleh JWT Middleware (Task 02 - Slide 14)
Route::middleware([JwtMiddleware::class])->group(function () {

    // Auth profile & session management
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Protected CRUD Resource Inventaris StokKos:
    // GET    /api/barangs       -> 200 OK (Read All)
    // POST   /api/barangs       -> 201 Created (Create)
    // GET    /api/barangs/{id}  -> 200 OK (Read One)
    // PUT    /api/barangs/{id}  -> 200 OK (Update)
    // DELETE /api/barangs/{id}  -> 200 OK (Delete)
    Route::apiResource('barangs', BarangController::class);

});
