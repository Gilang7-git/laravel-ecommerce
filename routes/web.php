<?php
/**
 * File: routes/web.php
 * 
 * GANTI SELURUH ISI FILE routes/web.php dengan code ini
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes (untuk yang belum login)
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    
    // Register routes
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated routes (untuk yang sudah login)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Cart routes
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
        Route::get('/', [CartController::class, 'view'])->name('view');
        Route::delete('/{cartItem}', [CartController::class, 'remove'])->name('remove');
        Route::patch('/{cartItem}', [CartController::class, 'update'])->name('update');
    });
    
    // Order routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}/success', [OrderController::class, 'success'])->name('success');
    });
    
    // Checkout routes
    Route::prefix('checkout')->name('checkout')->group(function () {
        Route::get('/', [OrderController::class, 'checkout']);
        Route::post('/process', [OrderController::class, 'process'])->name('.process');
    });
});