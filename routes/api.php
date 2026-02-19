<?php

use App\Http\Controllers\Api\AdminPostController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\FileUploadController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PostSearchController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/profile', [UserProfileController::class, 'show']);
    Route::put('/profile', [UserProfileController::class, 'update']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);

    Route::get('/posts/search', PostSearchController::class);
    Route::get('/posts', [PostController::class, 'index']);
    Route::post('/posts', [PostController::class, 'store']);
    Route::get('/posts/{post}', [PostController::class, 'show']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);
    Route::get('/posts/trashed/list', [PostController::class, 'trashed']);
    Route::post('/posts/{id}/restore', [PostController::class, 'restore']);

    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    Route::post('/inventory/purchase', [InventoryController::class, 'purchase']);
    Route::get('/inventory/{product}', [InventoryController::class, 'stock']);

    Route::get('/{type}/{id}/comments', [CommentController::class, 'index']);
    Route::post('/{type}/{id}/comments', [CommentController::class, 'store']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    Route::get('/uploads', [FileUploadController::class, 'index']);
    Route::post('/uploads', [FileUploadController::class, 'store']);
    Route::delete('/uploads/{id}', [FileUploadController::class, 'destroy']);

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/posts', [AdminPostController::class, 'index']);
        Route::delete('/posts/{post}', [AdminPostController::class, 'destroy']);
        Route::post('/posts/{post}/feature', [AdminPostController::class, 'featureToggle']);
    });
});
