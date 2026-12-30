<?php

use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Week 12: CRUD + File Upload)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('barangs.index');
});

Route::resource('barangs', BarangController::class);
