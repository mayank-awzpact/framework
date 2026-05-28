<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PostController;
use App\Http\Controllers\NewsCategoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use UniSharp\LaravelFileManager\Lfm;
use Livewire\Volt\Volt;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\SubscribersController;
use App\Http\Controllers\MetaController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\CircularController;
use App\Http\Controllers\BudgetController;



Route::get('/in/{slug}', function ($slug) {
    return redirect('/posts/' . $slug, 301);
});


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/set-site/{site}', function ($site) {

    if (!in_array($site, ['apnokaca', 'myitr'])) {
        $site = 'apnokaca';
    }

    session()->put('selected_site', $site);
    return redirect()->route('dashboard');
});


// frontend
Route::get('/privacy_policy', [FrontendController::class, 'privacy_policy']);
Route::get('/author', [FrontendController::class, 'author']);
Route::get('/Contact', [FrontendController::class, 'Contact']);
Route::get('/showCategory/{slug}/{id}', [FrontendController::class, 'showCategory']);
Route::get('/income-tax', [FrontendController::class, 'view_income_tax']);
Route::get('/gst', [FrontendController::class, 'view_gst']);
Route::get('/finance', [FrontendController::class, 'view_finance']);
Route::get('/rbi', [FrontendController::class, 'view_rbi']);
Route::get('/budget', [FrontendController::class, 'view_budget']);
Route::get('/compliance', [FrontendController::class, 'view_compliance']);
Route::get('/notice', [FrontendController::class, 'view_notice']);
Route::get('/Pan_Aadhaar_News', [FrontendController::class, 'view_Pan_Aadhaar_News']);
Route::get('posts/{slug}', [FrontendController::class, 'show_post']);
Route::post('/submit-comment/{post}', [FrontendController::class, 'submitComment'])->name('comment.submit');
Route::post('/post-like', [FrontendController::class, 'updateLike'])->name('post.like');
Route::post('/subscribe', [FrontendController::class, 'store'])->name('subscribe.store');







   Route::prefix('administrator')->middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');



    Route::prefix('post')->group(function () {
        Route::get('/', [PostController::class, 'index'])->name('post.index');
        Route::get('/form', [PostController::class, 'post_form'])->name('post.form');
        Route::post('/', [PostController::class, 'store'])->name('post.store');

        Route::get('/edit/{id}', [PostController::class, 'edit'])->name('post.edit');
        Route::post('/update/{id}', [PostController::class, 'update'])->name('post.update');

        Route::delete('/delete/{id}', [PostController::class, 'destroy'])->name('post.destroy');
        Route::get('/trash', [PostController::class, 'view_trash'])->name('post.trash');
        Route::post('/post/restore/{id}', [PostController::class, 'restore'])->name('post.restore');
Route::post('/upload_seprate_file', [PostController::class, 'upload_seprate_file'])->name('upload_seprate_file');

    });


    Route::prefix('meta')->group(function () {
    Route::get('/', [MetaController::class, 'index'])->name('meta.index');
    Route::get('/form', [MetaController::class, 'meta_form'])->name('meta.form');
    Route::post('/', [MetaController::class, 'store'])->name('meta.store');

    Route::get('/edit/{id}', [MetaController::class, 'edit'])->name('meta.edit');
    Route::put('/update/{id}', [MetaController::class, 'update'])->name('meta.update');

    Route::delete('/delete/{id}', [MetaController::class, 'destroy'])->name('meta.destroy');
    Route::get('/trash', [MetaController::class, 'view_trash'])->name('meta.trash');
    Route::post('/restore/{id}', [MetaController::class, 'restore'])->name('meta.restore');
    });





    Route::prefix('comment')->group(function () {
        Route::get('/', [CommentController::class, 'index'])->name('comment.index');
        Route::put('/{id}', [CommentController::class, 'update'])->name('comment.update');

    });

        Route::prefix('subscribers')->group(function () {
        Route::get('/', [SubscribersController::class, 'index'])->name('subscribers.index');
    });


    Route::prefix('news_categories')->group(function () {
        Route::get('/', [NewsCategoryController::class, 'index'])->name('news_categories.index');
        Route::get('/form', [NewsCategoryController::class, 'tags_form'])->name('news_categories.form');
        Route::post('/', [NewsCategoryController::class, 'store'])->name('news_categories.store');

        Route::get('/edit/{id}', [NewsCategoryController::class, 'edit'])->name('news_categories.edit');
        Route::post('/update/{id}', [NewsCategoryController::class, 'update'])->name('news_categories.update');
        Route::delete('/delete/{id}', [NewsCategoryController::class, 'destroy'])->name('news_categories.destroy');
    });


    Route::prefix('myitr_news')->group(function () {
        Route::get('/', [NewsController::class, 'index'])->name('myitr_news.index');
        Route::get('/form', [NewsController::class, 'form'])->name('myitr_news.form');
        Route::post('/', [NewsController::class, 'store'])->name('myitr_news.store');

        Route::get('/edit/{id}', [NewsController::class, 'edit'])->name('myitr_news.edit');
        Route::post('/update/{id}', [NewsController::class, 'update'])->name('myitr_news.update');
        Route::delete('/delete/{id}', [NewsController::class, 'destroy'])->name('myitr_news.destroy');
    });
    Route::prefix('circular')->group(function () {

        Route::get('/', [CircularController::class, 'index'])
            ->name('circular.index');

        Route::get('/form', [CircularController::class, 'create'])
            ->name('circular.form');

        Route::post('/', [CircularController::class, 'store'])
            ->name('circular.store');

        Route::get('/edit/{id}', [CircularController::class, 'edit'])
            ->name('circular.edit');

        Route::post('/update/{id}', [CircularController::class, 'update'])
            ->name('circular.update');

    });



   Route::prefix('budget')->group(function () {

            Route::get('/', [BudgetController::class, 'index'])
                ->name('budget.index');
            Route::get('/budget', [BudgetController::class, 'budget'])
                ->name('budget.budget');
            Route::get('/budget/{slug}', [BudgetController::class, 'show_budget'])
                ->name('budget.show');
            Route::get('/form', [BudgetController::class, 'create'])
                ->name('budget.form');

            Route::post('/', [BudgetController::class, 'store'])
                ->name('budget.store');

            Route::get('/edit/{id}', [BudgetController::class, 'edit'])
                ->name('budget.edit');

            Route::post('/update/{id}', [BudgetController::class, 'update'])
                ->name('budget.update');
                Route::get('/budget', [BudgetController::class, 'budget'])
                ->name('budget.budget');

        });

        Route::prefix('category')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('category.index');
            Route::get('/form', [CategoryController::class, 'category_form'])->name('category.form');
            Route::post('/', [CategoryController::class, 'store'])->name('category.store');

            Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
            Route::post('/category/{id}/update', [CategoryController::class, 'update'])->name('category.update');
            Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

        });


        Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('users.index');
        Route::get('/form', [UserController::class, 'create'])->name('users.form');
        Route::post('/', [UserController::class, 'store'])->name('users.store');

        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
        Route::post('/update/{id}', [UserController::class, 'update'])->name('users.update');

        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/trash', [UserController::class, 'view_trash'])->name('users.trash');
        Route::post('/restore/{id}', [UserController::class, 'restore'])->name('users.restore');
    });





    Route::view('/profile', 'profile')->name('profile');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect()->route('home');
    })->middleware('throttle:5,1')->name('logout');
});
Route::get('/budget-2026', [BudgetController::class, 'budget'])
                ->name('budget-2026');
                
            Route::get('/budget/{slug}', [BudgetController::class, 'show_budget'])
                ->name('budget.show');

Route::group(['prefix' => 'filemanager', 'middleware' => ['web', 'auth']], function () {
    Lfm::routes();
});


require __DIR__.'/auth.php';




Route::get('/sitemap.xml', [SitemapController::class, 'index']);





