<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;

Route::get('cart/{user}/create', [CartController::class, 'store'])->name("cart.create");
Route::get('/cart/{cart}/add/{productCode}', [CartController::class, 'addToCart'])->name("cart.add");
Route::get('/cart/{cart}/total', [CartController::class, 'getTotal'])->name("cart.total");
