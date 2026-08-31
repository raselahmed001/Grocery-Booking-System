<?php

use App\Http\Controllers\Admin\GroceryItemController as AdminGroceryItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GroceryItemController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

Route::middleware(['auth:api', 'role:admin'])->prefix('admin')->group(function () {
    Route::apiResource('grocery-items', AdminGroceryItemController::class);
});

Route::middleware(['auth:api', 'role:user'])->group(function () {
    Route::get('grocery-items', [GroceryItemController::class, 'index']);
    Route::get('grocery-items/{grocery_item}', [GroceryItemController::class, 'show']);

    Route::get('orders', [OrderController::class, 'index']);
    Route::post('orders', [OrderController::class, 'store']);
    Route::get('orders/{order}', [OrderController::class, 'show']);
});
