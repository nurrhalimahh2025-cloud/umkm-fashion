<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ChatController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. these
| routes are loaded by the RouteServiceProvider within a "web" middleware group.
|
*/

// Admin Login Routes (Guest only for login page)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
});

// Authenticated Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/report', [ReportController::class, 'index'])->name('report');
    
    // Order Management
    Route::post('/orders/{order}/approve-cancel', [OrderController::class, 'approveCancel'])->name('approve_cancel');
    Route::post('/orders/{order}/reject-cancel', [OrderController::class, 'rejectCancel'])->name('reject_cancel');
    Route::patch('/orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update_status');

    // Chat Management
    Route::get('/chat', [ChatController::class, 'indexAdmin'])->name('chat.index');
    Route::get('/chat/{user}', [ChatController::class, 'showAdmin'])->name('chat.show');
    Route::post('/chat/reply', [ChatController::class, 'reply'])->name('chat.reply');
    
    // Note: Product management routes are currently shared/mixed. 
    // We will separate them in the next step, but for now we keep them where they function or move them here if purely admin.
    // The previous web.php had products create/edit/delete protected by 'auth'.
    // If admins are the ONLY ones creating products, we should move them here.
    // Assuming 'auth' was used generally, but let's check roles.
    // For now, I'll keep the separation clean and assume ProductController CRUD is for Admin.
    
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});
