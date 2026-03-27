<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Posts CRUD Routes
Route::apiResource('posts', PostController::class);

Route::post('/user', function (Request $request) {
    return 'hello';
});
