<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RatingController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\CategoryController;

Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // User Routes
    Route::get('/me/{id}', [UserController::class, 'me']);
    Route::post('/logout/{id}', [UserController::class, 'logout']);
    Route::post('/profile', [UserController::class, 'updateProfile']);

    // Article Routes
    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/my/{id}', [ArticleController::class, 'myArticles']);
    Route::post('/articles', [ArticleController::class, 'store']);
    Route::get('/articles/{article}', [ArticleController::class, 'show']);
    Route::post('/articles/{article}', [ArticleController::class, 'update']);
    Route::post('/articles/{article}/submit', [ArticleController::class, 'submit']);
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy']);

    // Categories
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::post('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
    Route::post('/categories/{category}/subscribe', [CategoryController::class, 'toggleSubscribe']);

    // Comments
    Route::post('/articles/{article}/comments', [CommentController::class, 'store']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    // Ratings
    Route::post('/articles/{article}/rate',[RatingController::class, 'store']);
    
});
