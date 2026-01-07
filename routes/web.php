<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\CustomerController;


// --- HALAMAN DEPAN ---
Route::get('/', function () {
    return view('welcome');
})->name('home');

// --- OTENTIKASI ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- AREA PROTECTED (LOGIN DULU) ---
Route::middleware(['auth'])->group(function () {

    // A. AREA TENANT (PENJUAL)
    // Pastikan middleware 'is_tenant' sudah didaftarkan di bootstrap/app.php
    Route::middleware(['is_tenant'])->group(function () {
        Route::get('/tenant/dashboard', [TenantController::class, 'dashboard'])->name('tenant.dashboard');
        Route::get('/tenant/product/create', [TenantController::class, 'createProduct'])->name('tenant.product.create');
        Route::post('/tenant/product/store', [TenantController::class, 'storeProduct'])->name('tenant.product.store');
        Route::patch('/tenant/order/{id}/status', [TenantController::class, 'updateOrderStatus'])->name('tenant.order.updateStatus');
        Route::patch('/tenant/order/{id}/hide', [TenantController::class, 'hideOrder'])->name('tenant.order.hide');
        
    });


    // B. AREA CUSTOMER (PEMBELI)
    Route::get('/marketplace', [CustomerController::class, 'index'])->name('customer.index');
    Route::get('/marketplace/{id}', [CustomerController::class, 'show'])->name('customer.show');
    Route::post('/order/store', [App\Http\Controllers\OrderController::class, 'store'])->name('order.store');

    // Placeholder Fitur Lain
    Route::get('/cart', function(){ return "Keranjang Belanja"; })->name('cart.index');
    Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/checkout', [App\Http\Controllers\CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/history', function(){ return "Riwayat Pesanan"; })->name('customer.history');

    Route::get('/tenant/profile/edit', [TenantController::class, 'editProfile'])->name('tenant.profile.edit');
    Route::put('/tenant/profile/update', [TenantController::class, 'updateProfile'])->name('tenant.profile.update');
    Route::get('/tenant/product/{id}/edit', [TenantController::class, 'editProduct'])->name('tenant.product.edit');
    Route::put('/tenant/product/{id}', [TenantController::class, 'updateProduct'])->name('tenant.product.update');
    Route::delete('/tenant/product/{id}', [TenantController::class, 'destroyProduct'])->name('tenant.product.destroy');
    Route::patch('/tenant/toggle-status', [TenantController::class, 'toggleStatus'])->name('tenant.toggleStatus');

    Route::get('/payment/success/{id}', [App\Http\Controllers\CartController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/payment/{order}', [App\Http\Controllers\CartController::class, 'showPayment'])->name('customer.payment');

    Route::get('/history', [CustomerController::class, 'history'])->name('customer.history');

    Route::get('/order/{id}/review', [CustomerController::class, 'writeReview'])->name('customer.review.create');
    Route::post('/order/{id}/review', [CustomerController::class, 'storeReview'])->name('customer.review.store');

    Route::patch('/history/{id}/hide', [CustomerController::class, 'hideHistory'])->name('customer.history.hide');
});