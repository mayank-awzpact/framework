<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\AuthController;


Route::get('/test-api', function () {
    return response()->json(['message' => 'OK'], 200);
});

Route::get('/posts', [ApiController::class, 'bigpost']);
Route::get('/header_categories', [ApiController::class, 'Header_Categories']);
Route::get('/posts-by-category', [ApiController::class, 'getPostsByCategoryId']);
Route::get('/mini-posts', [ApiController::class, 'mini_post']);
Route::get('/categories', [ApiController::class, 'getCategories']);
Route::get('/trending-highlight', [ApiController::class, 'trending_highlight']);
Route::get('/trending_highlight_posts', [ApiController::class, 'trending_highlight_posts']);
Route::get('/posts-by-category/{id}', [ApiController::class, 'getPostsByCategoryId']);
Route::get('/getGst', [ApiController::class, 'getGst']);
Route::get('/posts/details/{id}', [ApiController::class, 'getPostDetails']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
});

Route::get('/search', [ApiController::class, 'search']);



