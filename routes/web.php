<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/register', [PageController::class, 'register'])->name('register');
Route::get('/shop', [PageController::class, 'shop'])->name('shop');
Route::get('/orders', [PageController::class, 'orders'])->name('orders');
Route::get('/locale/{locale}', [PageController::class, 'locale'])->name('locale.switch');
