<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ServicePackageController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Api\AuthController;

// --- RUTE PUBLIK (Bisa diakses tanpa token) ---
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/service-packages', [ServicePackageController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']); 
Route::get('/portfolios', [PortfolioController::class, 'index']);
Route::get('/portfolios/detail/{slug}', [PortfolioController::class, 'show']);

// PINDAHKAN KEDUA BARIS INI KE SINI (DI LUAR MIDDLEWARE)
Route::post('/service-packages', [ServicePackageController::class, 'store']);
Route::put('/service-packages/{id}', [ServicePackageController::class, 'update']);
// Jika lu pakai fitur hapus yang kita buat tadi, tambahkan ini juga:
Route::delete('/service-packages/{id}', [ServicePackageController::class, 'destroy']); 


// --- RUTE ADMIN (Tetap Wajib Login/Token) ---
Route::middleware('auth:sanctum')->group(function () {
    // Biarkan sisanya tetap di sini (Dashboard, Manajemen Order, Portfolio)
    Route::get('/admin/dashboard-stats', [DashboardController::class, 'getStats']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::put('/orders/{id}', [OrderController::class, 'update']);
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);
    
    Route::post('/portfolios', [PortfolioController::class, 'store']);
    Route::put('/portfolios/{id}', [PortfolioController::class, 'update']);
    Route::delete('/portfolios/{id}', [PortfolioController::class, 'destroy']);
});