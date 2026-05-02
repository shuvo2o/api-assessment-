<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/posts/bulk', [PostController::class, 'bulkStore']);
Route::get('/posts/latest', [PostController::class, 'getLatestPosts']);
