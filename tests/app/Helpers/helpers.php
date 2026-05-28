<?php

use App\Models\ApnokacaPost;
use App\Models\ApnokacaCategory;
use App\Models\ApnoCaKaViewBlog;
use App\Models\LikeBlogMyitr;
use App\Models\SubscribeUser;
use App\Models\BlogCommentApnoKaCa;
use App\Models\ApnokacaTag;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| BASIC COUNTS
|--------------------------------------------------------------------------
*/

if (!function_exists('getPostCount')) {
    function getPostCount()
    {
        return ApnokacaPost::where('is_deleted', 0)->count();
    }
}

if (!function_exists('getCategoryCount')) {
    function getCategoryCount()
    {
        return ApnokacaCategory::count();
    }
}

if (!function_exists('getSubscriberCount')) {
    function getSubscriberCount()
    {
        return SubscribeUser::count();
    }
}

if (!function_exists('getBlogTotalViews')) {
    function getBlogTotalViews()
    {
        return ApnoCaKaViewBlog::sum('view');
    }
}

if (!function_exists('getTotalBlogLikes')) {
    function getTotalBlogLikes()
    {
        return LikeBlogMyitr::sum('like');
    }
}

if (!function_exists('getTagCount')) {
    function getTagCount()
    {
        return ApnokacaTag::count();
    }
}

/*
|--------------------------------------------------------------------------
| CATEGORY HELPERS
|--------------------------------------------------------------------------
*/

if (!function_exists('getCategories')) {
    function getCategories()
    {
        return ApnokacaCategory::select('id', 'name', 'slug', 'created_at')
            ->latest()
            ->get();
    }
}

if (!function_exists('getCategoryPostCounts')) {
    function getCategoryPostCounts()
    {
        return ApnokacaCategory::withCount([
            'posts' => fn($q) => $q->where('status', 1)->where('is_deleted', 0)
        ])
        ->pluck('posts_count', 'name');
    }
}

if (!function_exists('getCategoryBadgeColor')) {
    function getCategoryBadgeColor($category)
    {
        $colors = [
            'Gst' => 'danger',
            'Income tax' => 'success',
            'Pan & Aadhaar News' => 'warning',
            'Budget' => 'info',
            'Finance' => 'success',
            'Notice' => 'secondary',
            'Compliance' => 'primary',
            'RBI' => 'danger',
            'Stock Market' => 'danger',
            'Technology' => 'primary',
            'Health' => 'info',
        ];

        return $colors[$category] ?? 'secondary';
    }
}

/*
|--------------------------------------------------------------------------
| GLOBAL POST FETCH HELPERS
|--------------------------------------------------------------------------
*/

if (!function_exists('mapPostData')) {
    function mapPostData($post)
    {
        $post->category_name = $post->categoryRelation->name ?? '';
        $post->view = $post->viewData->view ?? 0;
        $post->view_count = $post->viewData->view ?? 0;
        return $post;
    }
}

if (!function_exists('getLatestPosts')) {
    function getLatestPosts($limit = 1)
    {
        return ApnokacaPost::with(['categoryRelation:id,name', 'viewData:id,post_id,view'])
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->latest('published_at')
            ->take($limit)
            ->get(['id','blog_title','slug','intro_image','published_at','category'])
            ->map(fn($p) => mapPostData($p));
    }
}

if (!function_exists('getSmallPosts')) {
    function getSmallPosts($limit = 3)
    {
        $latestIds = getLatestPosts()->pluck('id')->toArray();

        return ApnokacaPost::with(['categoryRelation:id,name', 'viewData:id,post_id,view'])
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->whereNotIn('id', $latestIds)
            ->latest('published_at')
            ->take($limit)
            ->get(['id','blog_title','slug','intro_image','published_at','category'])
            ->map(fn($p) => mapPostData($p));
    }
}

/*
|--------------------------------------------------------------------------
| CATEGORY-SPECIFIC POST BLOCKS
|--------------------------------------------------------------------------
*/

if (!function_exists('getPostsByCategory')) {
    function getPostsByCategory($categoryName, $limit = 3)
    {
        return ApnokacaPost::with(['categoryRelation:id,name', 'viewData:id,post_id,view'])
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->whereHas('categoryRelation', fn($q) => $q->where('name', $categoryName))
            ->latest()
            ->take($limit)
            ->get(['id','blog_title','slug','intro_image','published_at','synopsis','category'])
            ->map(fn($p) => mapPostData($p));
    }
}

if (!function_exists('incomePosts')) {
    function incomePosts($limit = 3)
    {
        return getPostsByCategory('Income tax', $limit);
    }
}

if (!function_exists('gstPosts')) {
    function gstPosts($limit = 3)
    {
        return getPostsByCategory('Gst', $limit);
    }
}

if (!function_exists('budgetPosts')) {
    function budgetPosts($limit = 4)
    {
        return getPostsByCategory('Budget', $limit);
    }
}

if (!function_exists('financePosts')) {
    function financePosts($limit = 4)
    {
        return getPostsByCategory('Finance', $limit);
    }
}

/*
|--------------------------------------------------------------------------
| LATEST + STATS
|--------------------------------------------------------------------------
*/

if (!function_exists('getLatestFourPosts')) {
    function getLatestFourPosts()
    {
        return ApnokacaPost::latest()
            ->take(4)
            ->get(['id','blog_title','slug','intro_image','created_at']);
    }
}

if (!function_exists('getLatestFourComment')) {
    function getLatestFourComment()
    {
        return BlogCommentApnoKaCa::with('post:id,blog_title,slug,intro_image')
            ->latest()
            ->take(4)
            ->get(['id','name','email','comment','post_id','created_at']);
    }
}

if (!function_exists('getTodayPostCount')) {
    function getTodayPostCount()
    {
        return ApnokacaPost::whereDate('created_at', Carbon::today())->count();
    }
}

if (!function_exists('getTodaySubscriberCount')) {
    function getTodaySubscriberCount()
    {
        return SubscribeUser::whereDate('created_at', Carbon::today())->count();
    }
}

if (!function_exists('getTodayCommentCount')) {
    function getTodayCommentCount()
    {
        return BlogCommentApnoKaCa::whereDate('created_at', Carbon::today())->count();
    }
}

if (!function_exists('getTodayLikeCount')) {
    function getTodayLikeCount()
    {
        return LikeBlogMyitr::whereDate('created_at', Carbon::today())->count();
    }
}

if (!function_exists('getCategoryWisePostCounts')) {
    function getCategoryWisePostCounts()
    {
        return ApnokacaCategory::whereIn('name', ['Income tax','Compliance','Notice','Gst'])
            ->withCount(['posts' => fn($q) => $q->where('status', 1)->where('is_deleted', 0)])
            ->pluck('posts_count', 'name')
            ->toArray();
    }
}

if (!function_exists('latestUpdates')) {
    function latestUpdates($limit = 4)
    {
        return ApnokacaPost::where('status', 1)
            ->where('is_deleted', 0)
            ->latest()
            ->take($limit)
            ->get(['id','blog_title','slug','intro_image','created_at']);
    }
}

/*
|--------------------------------------------------------------------------
| SEARCH FEATURE
|--------------------------------------------------------------------------
*/

if (!function_exists('searchBlogs')) {
    function searchBlogs($keyword, $limit = 10)
    {
        $keyword = trim(strip_tags($keyword));

        return ApnokacaPost::with(['categoryRelation:id,name', 'viewData:id,post_id,view'])
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->where(function ($q) use ($keyword) {
                $q->where('blog_title', 'LIKE', "%$keyword%")
                    ->orWhere('content', 'LIKE', "%$keyword%")
                    ->orWhereHas('categoryRelation', fn($c) => $c->where('name', 'LIKE', "%$keyword%"));
            })
            ->latest('published_at')
            ->take($limit)
            ->get(['id','blog_title','slug','intro_image','published_at','category'])
            ->map(fn($p) => mapPostData($p));
    }
}
