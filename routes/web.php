<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\AdminLoginController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.report');
        }
        return redirect()->route('home');
    }
    return view('welcome');
});

// Authentication Routes
Auth::routes();

// Authenticated Routes (User)
Route::middleware(['auth'])->group(function () {
    // Order Routes
    Route::post('/checkout/process', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    
    // Cart Routes
    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::get('/add-to-cart/{id}', [App\Http\Controllers\CartController::class, 'addToCart'])->name('cart.add');
    Route::patch('/cart-update', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart-remove', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/checkout', [App\Http\Controllers\CartController::class, 'checkout'])->name('cart.checkout');

    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        
    // Payment Routes
    Route::get('/payments', [App\Http\Controllers\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{order}', [App\Http\Controllers\PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{order}/process', [App\Http\Controllers\PaymentController::class, 'process'])->name('payments.process');
    
    // Review Routes
    Route::post('/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
    
    // Chat Routes (User)
    Route::post('/chat/send', [App\Http\Controllers\ChatController::class, 'store'])->name('chat.store');
    Route::get('/chat', [App\Http\Controllers\ChatController::class, 'indexUser'])->name('chat.index');
});

// Product Routes (Public)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Product Show (Public) - MUST come AFTER /products/create
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');