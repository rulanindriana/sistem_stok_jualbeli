<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\MitraStoreController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Pengirim\DashboardController as PengirimDashboard;
use App\Http\Controllers\Pengirim\TransaksiController;
use App\Http\Controllers\Pengirim\ReturController;
use App\Http\Controllers\Pengirim\PengirimAuthController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Login routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');

    // Tambah User
    Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');

    // Edit User
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');

    // Hapus User
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    Route::resource('suppliers', SupplierController::class);
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('admin.suppliers.store');

    Route::resource('mitra', MitraStoreController::class);

    Route::resource('products', ProductController::class);
    Route::get('products/{id}/stock', [ProductController::class, 'stock'])->name('admin.products.stock');
    Route::post('products/{id}/stock', [ProductController::class, 'storeStock'])->name('admin.products.stock.store');

    Route::get('/admin/riwayat-stok', [\App\Http\Controllers\Admin\ProductStockController::class, 'index'])->name('riwayat.stok');

    // Transaksi 
    Route::get('/transaksi', [\App\Http\Controllers\Admin\TransaksiController::class, 'index'])->name('transaksi.index');

    //Riwayat
    Route::get('/riwayat-transaksi', [\App\Http\Controllers\Admin\RiwayatTransaksiController::class, 'index'])->name('riwayat.transaksi');

    //Laporan
    Route::get('/laporan', [App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [App\Http\Controllers\Admin\LaporanController::class, 'cetak'])->name('laporan.cetak');


    
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});


Route::middleware(['auth', 'role:pengirim'])
    ->prefix('pengirim')
    ->name('pengirim.')
    ->group(function () {
        Route::get('/dashboard', [PengirimDashboard::class, 'index'])->name('dashboard');

        // Transaksi
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');

        // Download PDF
        Route::get('/transaksi/{id}/pdf', [TransaksiController::class, 'downloadPdf'])->name('transaksi.pdf');

        // Retur
        Route::get('/retur', [ReturController::class, 'index'])->name('retur.index');
        Route::get('/retur/create', [ReturController::class, 'create'])->name('retur.create');
        Route::post('/retur', [ReturController::class, 'store'])->name('retur.store');

        Route::prefix('retur')->name('retur.')->group(function () {
            Route::get('/', [ReturController::class, 'index'])->name('index');
            Route::get('/create', [ReturController::class, 'create'])->name('create');
            Route::post('/', [ReturController::class, 'store'])->name('store');
            Route::get('/riwayat', [ReturController::class, 'riwayat'])->name('riwayat');
        });

        Route::post('/logout', [PengirimAuthController::class, 'logout'])->name('logout');
    });
