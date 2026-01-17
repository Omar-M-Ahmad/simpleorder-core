<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\ProductController;
use Illuminate\Support\Facades\Route;

// Route For Home Page 
Route::view('/landing', 'landing')->name('landing');

// Route For Home Page 
Route::get('/', HomeController::class)
    ->name('home');

// Routes For Products
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])
    ->name('products.show');

// Routes For Order
Route::post('/order', [OrderController::class, 'store'])
    ->name('orders.store');


// Routs For Admin
require __DIR__ . '/admin.php';

// Routs For Authentction
require __DIR__ . '/auth.php';
