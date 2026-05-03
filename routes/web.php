<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\RoomController;     
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Manajemen Aset Laboratorium
|--------------------------------------------------------------------------
*/
Route::get('/gas-import', function () {
    try {
        $path = base_path('db_labinventaris.sql');
        if (!File::exists($path)) {
            return "File SQL nggak ketemu di folder project: " . $path;
        }

        // 1. Matikan pengecekan relasi biar bisa hapus tabel dengan aman
        Schema::disableForeignKeyConstraints();

        // 2. Ambil semua nama tabel yang ada di database Railway saat ini
        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $keyName = "Tables_in_" . $dbName;

        // 3. Hapus semua tabel satu per satu
        foreach ($tables as $table) {
            Schema::drop($table->$keyName);
        }

        // 4. Nyalakan lagi pengecekan relasi
        Schema::enableForeignKeyConstraints();

        // 5. Eksekusi file SQL dari localhost lo
        DB::unprepared(File::get($path));

        return "ALHAMDULILLAH! Database dibersihkan dan data berhasil pindah semua, Ris!";
    } catch (\Exception $e) {
        return "ADUHH ERROR LAGI: <br><br>" . $e->getMessage();
    }
});
// Rute Utama: Langsung arahkan ke Dashboard
// Middleware 'auth' nanti yang otomatis nendang ke Login kalau belum masuk
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Semua rute di bawah ini wajib Login
Route::middleware('auth')->group(function () {
    
    /**
     * 1. FITUR UNTUK SEMUA ROLE (Admin, Laboran, Peminjam)
     */
    Route::get('/dashboard', [AssetController::class, 'dashboard'])->name('dashboard');
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    
    // Alur Peminjaman untuk Mahasiswa/User
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create'); 
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/my-loans', [LoanController::class, 'myLoans'])->name('loans.my_loans');

    /**
     * 2. FITUR KHUSUS ADMIN & LABORAN
     */
    Route::middleware('checkRole:admin,laboran')->group(function () {
        
        // Manajemen Aset (Tambah & Edit)
        Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');

        // Master Data (Kategori & Ruang)
        Route::resource('categories', CategoryController::class);
        Route::resource('rooms', RoomController::class);

        // Approval Peminjaman & Pengembalian
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::patch('/loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
        Route::patch('/loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');
        Route::patch('/loans/{loan}/return', [LoanController::class, 'returnAsset'])->name('loans.return');

        // Fitur Laporan PDF
        Route::get('/report/pdf', [AssetController::class, 'exportPdf'])->name('assets.pdf');
    });

    /**
     * 3. FITUR KHUSUS ADMIN SAJA
     */
    Route::middleware('checkRole:admin')->group(function () {
        Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    /**
     * 4. PROFILE MANAGEMENT
     */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';