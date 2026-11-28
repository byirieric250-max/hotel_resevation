
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FurnitureController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;

// Home page
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('furniture.index');
    }

    return view('welcome');
});

// Authentication routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/customers/create', [CustomerController::class, 'create'])
        ->name('customers.create');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->name('customers.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Change password
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])
        ->name('password.edit');

    Route::put('/change-password', [AuthController::class, 'updatePassword'])
        ->name('password.update');

    // Furniture list
    Route::get('/furniture', [FurnitureController::class, 'index'])
        ->name('furniture.index');

    // Administrator-only routes
    Route::middleware('admin')->group(function () {

        Route::resource('furniture', FurnitureController::class)
            ->except(['index', 'show']);

        Route::resource('customers', CustomerController::class)
            ->except(['create', 'store']);

        Route::resource('orders', OrderController::class)
            ->except(['edit']);
    });

    // Furniture details
    Route::get('/furniture/{furniture}', [FurnitureController::class, 'show'])
        ->name('furniture.show');

    // Customer routes
    Route::middleware('customer')->group(function () {

        // Customer order history
        Route::get('/my-orders', [OrderController::class, 'myOrders'])
            ->name('customer.orders');

        // Shopping cart
        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart.index');

        Route::post('/cart', [CartController::class, 'store'])
            ->name('cart.store');

        Route::put('/cart/{cart}', [CartController::class, 'update'])
            ->name('cart.update');

        Route::delete('/cart/{cart}', [CartController::class, 'destroy'])
            ->name('cart.destroy');

        // Checkout
        Route::post('/cart/checkout', [CartController::class, 'checkout'])
            ->name('cart.checkout');
    });
});
