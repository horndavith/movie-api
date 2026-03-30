<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Posts CRUD Routes
Route::apiResource('posts', PostController::class);

Route::get('/user', function (Request $request) {
    return 'hello';
});

// Product
Route::prefix('movie-ticket/v1')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/create/products', [ProductController::class, 'store']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);
});
