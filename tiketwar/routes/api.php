<?php

use App\Http\Controllers\Api\TokenController;
use App\Http\Controllers\Api\KonserController;
use App\Http\Controllers\Api\PesananController;
use App\Http\Controllers\Api\UlasanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ping', function () {
    return response()->json(['pesan' => 'API TiketWar aktif']);
});

Route::post('/login', [TokenController::class, 'store'])
    ->middleware('throttle:login')->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [TokenController::class, 'destroy'])
        ->name('api.logout');

    Route::get('/admin/pesanan', [PesananController::class, 'index'])
        ->name('api.admin.pesanan.index');

    // Admin menghapus ulasan
    Route::delete('/admin/ulasan/{ulasan}', [UlasanController::class, 'destroy'])
        ->whereNumber('ulasan')
        ->name('api.admin.ulasan.destroy');
});

Route::get('/konser', [KonserController::class, 'index'])
    ->name('api.konser.index');

Route::get('/konser/{konser}', [KonserController::class, 'show'])
    ->whereNumber('konser')->name('api.konser.show');

Route::post('/konser/{konser}/pesanan', [PesananController::class, 'store'])
    ->whereNumber('konser')->name('api.pesanan.store');

// Ulasan Konser
Route::get('/konser/{konser}/ulasan', [UlasanController::class, 'index'])
    ->whereNumber('konser')->name('api.ulasan.index');

Route::post('/ulasan', [UlasanController::class, 'store'])
    ->name('api.ulasan.store');
