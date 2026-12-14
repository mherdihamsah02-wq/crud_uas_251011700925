<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FashionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// ---------- Publik (tanpa login) ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/koleksi/{fashion}', [HomeController::class, 'show'])->name('koleksi.show');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Admin (wajib login) ----------
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('fashion/pdf', [FashionController::class, 'pdf'])->name('fashion.pdf');
    Route::resource('fashion', FashionController::class);
});
