
<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MyAccountController;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminProductController;


// ======================================
// HALAMAN PUBLIK TOKO YUAN
// ======================================

// Home
Route::get('/', [HomeController::class, 'index'])
    ->name('home.index');

// About
Route::get('/about', [HomeController::class, 'about'])
    ->name('home.about');

// Daftar Produk
Route::get('/products', [ProductController::class, 'index'])
    ->name('product.index');

// Detail Produk
Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('product.show');


// ======================================
// SHOPPING CART
// ======================================

// Menampilkan keranjang belanja
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

// Menambahkan produk ke keranjang
Route::post('/cart/add/{id}', [CartController::class, 'add'])
    ->name('cart.add');

// Mengosongkan keranjang
Route::post('/cart/delete', [CartController::class, 'delete'])
    ->name('cart.delete');


// ======================================
// HALAMAN KHUSUS PENGGUNA LOGIN
// ======================================

Route::middleware('auth')->group(function () {

    // Melakukan pembelian
    Route::post('/cart/purchase', [CartController::class, 'purchase'])
        ->name('cart.purchase');

    // Riwayat pesanan - Chapter 28
    Route::get('/my-account/orders', [MyAccountController::class, 'orders'])
        ->name('myaccount.orders');

});


// ======================================
// ADMIN PANEL - HANYA UNTUK ADMIN
// ======================================

Route::middleware('admin')->group(function () {

    // Admin Home
    Route::get('/admin', [AdminHomeController::class, 'index'])
        ->name('admin.home.index');

    // Manage Products
    Route::get('/admin/products', [AdminProductController::class, 'index'])
        ->name('admin.product.index');

    // Create Product
    Route::post('/admin/products/store', [AdminProductController::class, 'store'])
        ->name('admin.product.store');

    // Edit Product
    Route::get('/admin/products/{id}/edit', [AdminProductController::class, 'edit'])
        ->name('admin.product.edit');

    // Update Product
    Route::put('/admin/products/{id}', [AdminProductController::class, 'update'])
        ->name('admin.product.update');

    // Delete Product
    Route::delete('/admin/products/{id}', [AdminProductController::class, 'destroy'])
        ->name('admin.product.delete');

});


// ======================================
// LOGIN, REGISTER, DAN LOGOUT
// ======================================

Auth::routes();
