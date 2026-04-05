<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExplorerController;

/*
|--------------------------------------------------------------------------
| Web Routes - Marshall Explorer Project
|--------------------------------------------------------------------------
*/

// --- 1. Autentikasi ---
Route::get('/', function () {
    return redirect()->route('login');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register');
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->name('logout');
});

// --- 2. Dashboard & Deep Dive Navigation ---
Route::prefix('dashboard')->group(function () {
    
    // A. Route Statis & Aksi (HARUS DI ATAS Wildcard {path})
    // Menampilkan daftar dokumen utama (Level 0)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Simpan data (baik dokumen root baru maupun sub-data di dalam folder)
    Route::post('/store', [DashboardController::class, 'store'])->name('dashboard.store');
    
    // AJAX Content (Untuk update preview tanpa reload)
    Route::get('/content/{nama}', [DashboardController::class, 'getContent'])->name('dashboard.content');

    // CRUD Ops menggunakan ID (Gunakan prefix agar tidak bentrok dengan path)
    Route::delete('/delete/{id}', [DashboardController::class, 'destroy'])->name('dashboard.destroy');
    Route::put('/update/{id}', [DashboardController::class, 'update'])->name('dashboard.update');

    /**
     * B. LOGIKA UTAMA: Deep Dive Navigation (HARUS PALING BAWAH)
     * Regex '.*' memungkinkan path memiliki banyak slash (/)
     * Contoh: /dashboard/yuhuy/folderA/subFolderB
     */
    Route::get('/{path}', [DashboardController::class, 'show'])
        ->where('path', '.*') 
        ->name('dashboard.show');
});

// --- 3. Explorer (Sistem Edit JSON Interaktif) ---
Route::prefix('explorer')->group(function () {
    Route::get('/{path}', [ExplorerController::class, 'index'])
        ->where('path', '.*')
        ->name('explorer.index');
});

// --- 4. API Internal (Untuk Fitur Explorer AJAX) ---
Route::prefix('api')->group(function () {
    
    // Mengambil data/potongan HTML secara dinamis
    Route::get('/explorer-fetch/{path}', [ExplorerController::class, 'getContent'])
        ->where('path', '.*')
        ->name('api.explorer.fetch');

    // Operasi simpan dan hapus pada level Field/Object JSON
    Route::post('/explorer-store/{path}', [ExplorerController::class, 'store'])
        ->where('path', '.*')
        ->name('api.explorer.store');

    Route::post('/explorer-delete/{path}', [ExplorerController::class, 'destroy'])
        ->where('path', '.*')
        ->name('api.explorer.delete');
});