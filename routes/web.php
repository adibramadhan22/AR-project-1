<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

// Halaman depan (Landing Page)
Route::get('/', [MenuController::class, 'landing'])->name('home');

// Akses Pelanggan (Tanpa Akun / Tanpa Password — Terpisah dari Kasir)
Route::get('/pelanggan', [AuthController::class, 'showCustomerLogin'])->name('customer.entry');
Route::post('/login/customer', [AuthController::class, 'loginCustomer'])->name('login.customer');
Route::post('/menu/reset-session', [AuthController::class, 'resetCustomer'])->name('menu.reset');

// Portal Autentikasi Khusus Admin & Kasir
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/kasir/login', [AuthController::class, 'showKasirLogin'])->name('kasir.login');
Route::post('/login/kasir', [AuthController::class, 'loginKasir'])->name('login.kasir');
Route::post('/register/kasir', [AuthController::class, 'registerKasir'])->name('register.kasir');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Self-Order Pelanggan (tanpa wajib akun kasir, mendukung scan QR ?table=N)
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::post('/setup-database', [MenuController::class, 'setupDatabase'])->name('database.setup');
Route::post('/api/customer/session', [MenuController::class, 'saveCustomerSession'])->name('api.customer.session');
Route::post('/api/orders', [MenuController::class, 'storeOrder'])->name('api.orders.store');

// Panel Kasir (wajib login akun kasir)
Route::middleware('auth')->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::get('/kasir/qr', [KasirController::class, 'qr'])->name('kasir.qr');

    // API Manajemen Pesanan & Transaksi Kasir
    Route::get('/api/kasir/orders', [KasirController::class, 'getOrders'])->name('api.kasir.orders');
    Route::patch('/api/kasir/orders/{orderCode}/status', [KasirController::class, 'updateOrderStatus'])->name('api.kasir.orders.status');
    Route::post('/api/kasir/orders/clear-done', [KasirController::class, 'clearDoneOrders'])->name('api.kasir.orders.clear');

    Route::get('/api/kasir/transactions', [KasirController::class, 'getTransactions'])->name('api.kasir.transactions');
    Route::delete('/api/kasir/transactions', [KasirController::class, 'clearTransactions'])->name('api.kasir.transactions.clear');

    // API CRUD Menu (Database MySQL)
    Route::get('/api/kasir/products', [KasirController::class, 'getProducts'])->name('api.kasir.products.index');
    Route::post('/api/kasir/products', [KasirController::class, 'storeProduct'])->name('api.kasir.products.store');
    Route::put('/api/kasir/products/{product}', [KasirController::class, 'updateProduct'])->name('api.kasir.products.update');
    Route::delete('/api/kasir/products/{product}', [KasirController::class, 'destroyProduct'])->name('api.kasir.products.destroy');
});
