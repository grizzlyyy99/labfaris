<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\RoomController;     
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Manajemen Aset Laboratorium INV-LAB
|--------------------------------------------------------------------------
|
| Di sini tempat lo ngatur rute akses web lo. "Pagar gaib" role-based 
| akses diatur lewat middleware 'role' yang nembak meme kalau nyasar.
|
*/

// Rute Utama: Langsung lempar ke Dashboard kalau sudah login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Semua rute di bawah ini WAJIB Login
Route::middleware('auth')->group(function () {
    
    /**
     * 1. AKSES UMUM (Admin, Laboran, User/Peminjam)
     * Menu dasar yang bisa dilihat semua orang setelah login.
     */
    Route::get('/dashboard', [AssetController::class, 'dashboard'])->name('dashboard');
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    
    // Fitur Peminjaman mandiri untuk Mahasiswa/User
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create'); 
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/my-loans', [LoanController::class, 'myLoans'])->name('loans.my_loans');

    /**
     * 2. AKSES MENENGAH (Admin & Laboran)
     * User biasa (mahasiswa) nggak boleh lewat sini. 
     * Kalau nekat, langsung kena semprot: "LAU SAPE MPRUY?!" 😂
     */
    Route::middleware('role:admin,laboran')->group(function () {
        
        // Kelola Aset (Tambah, Edit, Update)
        Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');

        // Master Data (Kategori Barang & Nama Ruangan)
        Route::resource('categories', CategoryController::class);
        Route::resource('rooms', RoomController::class);

        // Approval Peminjaman & Proses Pengembalian Barang
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::patch('/loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
        Route::patch('/loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');
        Route::patch('/loans/{loan}/return', [LoanController::class, 'returnAsset'])->name('loans.return');

        // Fitur Cetak Laporan PDF
        Route::get('/report/pdf', [AssetController::class, 'exportPdf'])->name('assets.pdf');
    });

    /**
     * 3. AKSES VVIP (Hanya untuk Admin Saja)
     * Laboran pun nggak bisa masuk ke sini. Khusus buat si Bos!
     */
    Route::middleware('role:admin')->group(function () {
        // Hapus aset hanya boleh Admin
        Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
        
        // Manajemen Akun Pengguna
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    /**
     * 4. PENGATURAN PROFIL
     */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Load rute autentikasi bawaan Laravel (Login, Register, dll)
require __DIR__.'/auth.php';