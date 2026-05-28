<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MyitrNewsController;
use App\Http\Controllers\Api\ContactUsController;


Route::get('/test-api', function () {
    return response()->json(['message' => 'OK'], 200);
});
Route::middleware(['check.origin'])->group(function () {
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

Route::get('/blog', [ApiController::class, 'get_blog']);
Route::get('/V2/bigpost_myitronline', [ApiController::class, 'bigpost_myitronline']);



Route::get('/myitr-news/latest', [MyitrNewsController::class, 'latest']);
Route::get('/myitr-news/right-side', [MyitrNewsController::class, 'news_right_side']);
Route::get('/myitr-news/show/{slug}', [MyitrNewsController::class, 'show']);
Route::get('/news/search', [MyitrNewsController::class, 'search']);
Route::get('/myitr-news/categories', [MyitrNewsController::class, 'categories']);
Route::get('/myitr-news/featured', [MyitrNewsController::class, 'featuredIncomeTax']);


Route::get('/myitr-news/group-new', [MyitrNewsController::class, 'group_new']);
Route::get('/myitr-news/global-rbi', [MyitrNewsController::class, 'global_rbi_news']);
Route::get('/myitr-news/by-category-type', [MyitrNewsController::class, 'categoryByType']);

// contact us

Route::post('/contact-us', [ContactUsController::class, 'store']);



Route::get('/budget/{slug}', [ApiController::class, 'showBudget']);
Route::get('/small-posts', [ApiController::class, 'smallPosts']);
Route::get('/budgets', [ApiController::class, 'budgetList']);
 });




