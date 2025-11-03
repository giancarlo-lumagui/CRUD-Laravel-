<?php

use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UserController;
use App\Models\Products;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('index');
});

// auth routes
Route::get('register', [UserController::class, 'showRegister'])->name('register');
Route::get('login', [UserController::class, 'showLogin'])->name('login');

Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);

Route::post('logout', [UserController::class, 'logout'])->name('logout');

// products routes
Route::get('/products', function(){
    return view('products.index');
});

Route::get('/products/data', [ProductsController::class, 'index']);
Route::get('/products/{id}', [ProductsController::class, 'show']);
Route::delete('/products/{id}', [ProductsController::class, 'destroy']);
Route::put('/products/{id}', [ProductsController::class, 'update']);

