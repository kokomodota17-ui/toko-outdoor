<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RbacController;
use App\Http\Controllers\OrderController;

// Halaman awal langsung arahkan ke login
Route::get('/', function () {
    return redirect('/login');
});

// Route Autentikasi (Hanya untuk tamu / belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Route Terproteksi (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Utama (Menampilkan ringkasan sesuai role & permission)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 1. CRUD Kategori (Dilindungi permission: manage_categories)
    Route::middleware('permission:manage_categories')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
    });

    // 2. CRUD Produk Outdoor (Dilindungi permission: manage_products)
    Route::middleware('permission:manage_products')->group(function () {
        Route::resource('products', ProductController::class)->except(['create', 'show', 'edit']);
    });

    // 3. CRUD User & Pengelolaan RBAC (Dilindungi permission: manage_users)
    Route::middleware('permission:manage_users')->group(function () {
        Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
        Route::get('/rbac', [RbacController::class, 'index'])->name('rbac.index');
        Route::put('/rbac/{role}', [RbacController::class, 'update'])->name('rbac.update');
    });

    // Fitur Kasir: Proses Pesanan Masuk (Dilindungi permission: manage_orders)
    Route::middleware('permission:manage_orders')->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    });

    // Fitur Customer: Katalog & Buat Pesanan (Dilindungi permission: create_order)
    Route::middleware('permission:create_order')->group(function () {
        Route::get('/catalog', [OrderController::class, 'catalog'])->name('catalog.index');
        Route::post('/catalog/order', [OrderController::class, 'store'])->name('catalog.store');
    });
});