<?php

use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ReturningController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('users')->group(function () {
        Route::get('{user}', [UserController::class, 'show']);
        Route::post('logout', [UserController::class, 'logout']);
    });

    Route::resource('items', ItemController::class);

    Route::resource('units', UnitController::class);
    
    Route::prefix('carts')->group(function () {
        Route::get('get-or-create-cart', [CartController::class, 'getOrCreateCart']);
        Route::get('{cart}/borrowing', [BorrowingController::class, 'getByCart']);
        Route::post('{cart}/add-item', [CartController::class, 'addItem']);
        Route::delete('{cart}/remove-item/{cartItem}', [CartController::class, 'removeItem']);
    });
    Route::resource('carts', CartController::class);

    Route::resource('borrowings', BorrowingController::class);

    Route::resource('returnings', ReturningController::class);
});