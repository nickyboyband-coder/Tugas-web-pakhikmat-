<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\Product;
use App\Http\Controllers\Admin\ProductController;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::get('/admin/users', function () {
        return view('admin.users');
    });

});
Route::middleware('guest')->group(function () {


    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::get('/register', function () {
        return view('register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');
});



Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/products', [ProductController::class, 'index']);
    Route::get('/admin/products/create', [ProductController::class, 'create']);
    Route::post('/admin/products', [ProductController::class, 'store']);
});

// CART & PEMBAYARAN (user)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index']);

    Route::post('/cart/items', [\App\Http\Controllers\CartController::class, 'store']);
    Route::put('/cart/items/{item}', [\App\Http\Controllers\CartController::class, 'update']);
    Route::delete('/cart/items/{item}', [\App\Http\Controllers\CartController::class, 'destroy']);

    Route::get('/cart/checkout', [\App\Http\Controllers\CartController::class, 'checkout']);

    Route::post('/payments', [\App\Http\Controllers\PaymentController::class, 'store']);
    Route::get('/payments', [\App\Http\Controllers\PaymentController::class, 'index']);
});


Route::get('/shop', function () {
    $products = Product::all();
    return view('shop', compact('products'));
});

Route::middleware('auth')->group(function () {

    Route::get('/home', function () {
        return view('home');
    })->name('home');

    Route::get('/detail/{id}', function ($id) {
        return view('detail', compact('id'));
    })->name('detail');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});