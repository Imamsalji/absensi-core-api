<?php

use App\Http\Controllers\absensi\AbsensiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('/admin/dashboard', function () {
            return "Halo Admin!";
        });

        Route::prefix('absen')->group(function () {
            Route::get('/', [AbsensiController::class, 'index'])->name('index');
            Route::get('/cekin', [AbsensiController::class, 'cekin'])->name('cekin');
            Route::get('/cekout', [AbsensiController::class, 'cekout'])->name('cekout');
        });
    });
    Route::middleware(['auth:sanctum', 'role:hrd,admin'])->group(function () {
        Route::get('/hrd/dashboard', function () {
            return "Halo HRD!";
        });
    });
    Route::middleware(['auth:sanctum', 'role:karyawan,admin'])->group(function () {
        Route::get('/karyawan/dashboard', function () {
            return "Halo Karyawan!";
        });
    });
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
