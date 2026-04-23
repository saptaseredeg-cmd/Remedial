<?php
use App\Http\Controllers\Owner\OwnerController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Report\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Karyawan\KaryawanController;
use App\Http\Controllers\Pelanggan\PelangganController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Grouping Route berdasarkan Role
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner', [OwnerController::class, 'index'])->name('owner.dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Admin - User Management (CRUD untuk pelanggan dan karyawan saja)
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.destroy');

});

// Admin & Karyawan - Layanan (Service) Management
Route::middleware(['auth', 'role:admin,karyawan'])->group(function () {
    Route::get('/layanan', [\App\Http\Controllers\ServiceController::class, 'index'])->name('layanan.index');
    Route::get('/layanan/create', [\App\Http\Controllers\ServiceController::class, 'create'])->name('layanan.create');
    Route::post('/layanan', [\App\Http\Controllers\ServiceController::class, 'store'])->name('layanan.store');
    Route::get('/layanan/{service}/edit', [\App\Http\Controllers\ServiceController::class, 'edit'])->name('layanan.edit');
    Route::put('/layanan/{service}', [\App\Http\Controllers\ServiceController::class, 'update'])->name('layanan.update');
    Route::delete('/layanan/{service}', [\App\Http\Controllers\ServiceController::class, 'destroy'])->name('layanan.destroy');
});

Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.dashboard');
    
    // Karyawan - Customer Transactions
    Route::get('/karyawan/customer-transactions', [KaryawanController::class, 'customerTransactions'])->name('karyawan.customer-transactions');
    Route::get('/karyawan/customer-transactions/create', [KaryawanController::class, 'createCustomerTransaction'])->name('karyawan.customer-transactions.create');
    Route::post('/karyawan/customer-transactions', [KaryawanController::class, 'storeCustomerTransaction'])->name('karyawan.customer-transactions.store');
    
    // Karyawan - Guest Transactions
    Route::get('/karyawan/guest-transactions', [KaryawanController::class, 'guestTransactions'])->name('karyawan.guest-transactions');
    Route::get('/karyawan/guest-transactions/create', [KaryawanController::class, 'createGuestTransaction'])->name('karyawan.guest-transactions.create');
    Route::post('/karyawan/guest-transactions', [KaryawanController::class, 'storeGuestTransaction'])->name('karyawan.guest-transactions.store');
    
    // Karyawan - Complete Transaction
    Route::patch('/karyawan/transactions/{transaction}/complete', [KaryawanController::class, 'completeTransaction'])->name('karyawan.transactions.complete');
    // Karyawan - Delete transaction (only when cancelled)
    Route::delete('/karyawan/transactions/{transaction}', [KaryawanController::class, 'destroyTransaction'])->name('karyawan.transactions.destroy');
});

Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.dashboard');
    
    // Pelanggan - Transactions
    Route::get('/pelanggan/transactions', [PelangganController::class, 'transactions'])->name('pelanggan.transactions');
    Route::get('/pelanggan/transactions/create', [PelangganController::class, 'createTransaction'])->name('pelanggan.transactions.create');
    Route::post('/pelanggan/transactions', [PelangganController::class, 'storeTransaction'])->name('pelanggan.transactions.store');
    Route::patch('/pelanggan/transactions/{transaction}/cancel', [PelangganController::class, 'cancelTransaction'])->name('pelanggan.transactions.cancel');
});

// Report - Laporan Keuangan (accessible oleh owner, admin, karyawan)
Route::middleware(['auth', 'role:owner,admin,karyawan'])->group(function () {
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    Route::post('/report/generate', [ReportController::class, 'generate'])->name('report.generate');
    Route::post('/report/export', [ReportController::class, 'export'])->name('report.export');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

