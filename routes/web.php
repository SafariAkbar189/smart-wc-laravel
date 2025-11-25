<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WcGeminiController;
use App\Http\Controllers\AdminController;

Route::get('/', [WcGeminiController::class, 'index']); // Halaman Depan (Load data dulu baru tampil)
Route::post('/pay', [WcGeminiController::class, 'createTransaction']); // Proses Bayar

// Rute Login (Bisa diakses siapa saja)
Route::get('/admin/login', [AdminController::class, 'loginPage'])->name('login');
Route::post('/admin/login', [AdminController::class, 'loginProcess']);
Route::get('/admin/logout', [AdminController::class, 'logout']);

// Rute Admin (Hanya bisa diakses jika sudah Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    
    // Produk
    Route::get('/admin/products', [AdminController::class, 'products']);
    Route::post('/admin/products', [AdminController::class, 'storeProduct']);
    Route::get('/admin/products/delete/{id}', [AdminController::class, 'destroyProduct']);
    
    // Pengaturan Key
    Route::get('/admin/settings', [AdminController::class, 'settings']);
    Route::post('/admin/settings', [AdminController::class, 'updateSettings']);
});