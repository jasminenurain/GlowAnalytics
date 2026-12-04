<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RespondentController;
use App\Http\Controllers\UsageRecordController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StatisticController;

// Halaman utama
Route::get('/', function () {
    return redirect('/dashboard');
});

// ==============================
// CRUD KATEGORI
// ==============================

Route::get('/categories', [CategoryController::class, 'index']);

Route::get('/categories/create', [CategoryController::class, 'create']);

Route::post('/categories', [CategoryController::class, 'store']);

Route::get('/categories/{id}/edit', [CategoryController::class, 'edit']);

Route::put('/categories/{id}', [CategoryController::class, 'update']);

Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);


// ==============================
// DATA PRODUK
// ==============================



// Halaman dan tambah produk
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);
// Halaman dan tambah produk
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);

// Edit produk
Route::get('/products/{id}/edit', [ProductController::class, 'edit']);

// Update produk
Route::put('/products/{id}', [ProductController::class, 'update']);

// Hapus produk
Route::delete('/products/{id}', [ProductController::class, 'destroy']);
// DATA RESPONDEN

Route::get('/respondents', [RespondentController::class, 'index'])
    ->name('respondents.index');

Route::get('/respondents/create', [RespondentController::class, 'create'])
    ->name('respondents.create');

Route::post('/respondents', [RespondentController::class, 'store'])
    ->name('respondents.store');

Route::get('/respondents/{id}/edit', [RespondentController::class, 'edit'])
    ->name('respondents.edit');

Route::put('/respondents/{id}', [RespondentController::class, 'update'])
    ->name('respondents.update');

Route::delete('/respondents/{id}', [RespondentController::class, 'destroy'])
    ->name('respondents.destroy');
    // DATA PENGGUNAAN - CRUD LENGKAP
Route::resource('usage-records', UsageRecordController::class)
    ->except(['show'])
    ->names('usage-records');
    // HALAMAN LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// HALAMAN YANG WAJIB LOGIN
Route::middleware('auth')->group(function () {

    // Dashboard
    // Jika route dashboard sudah ada, pindahkan route lama
    // ke dalam group ini, jangan membuat duplikat.
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Laporan Statistik
Route::get('/statistics', [StatisticController::class, 'index'])
    ->name('statistics.index');

// Alias agar URL /reports juga bisa dibuka
Route::get('/reports', [StatisticController::class, 'index'])
    ->name('reports.index');


});
// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');