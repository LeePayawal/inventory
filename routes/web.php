<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

// Public routes
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Supplier routes
    Route::resource('products', ProductController::class);
    Route::get('/supplier/orders', [OrderController::class, 'supplierOrders'])->name('supplier.orders');
    Route::post('/supplier/orders/{orderItem}/update-status', [OrderController::class, 'updateOrderStatus'])->name('supplier.orders.update-status');
    
    // Buyer routes
    Route::get('/buyer/products', [BuyerController::class, 'index'])->name('buyer.products');
    Route::get('/buyer/products/{product}', [BuyerController::class, 'show'])->name('buyer.show');
    
    // Cart routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Order routes
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/orders/place', [OrderController::class, 'placeOrder'])->name('orders.place');
    Route::get('/buyer/orders', [OrderController::class, 'buyerOrders'])->name('buyer.orders');
    Route::get('/buyer/orders/{order}', [OrderController::class, 'orderDetails'])->name('buyer.order.details');
});