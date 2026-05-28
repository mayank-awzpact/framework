<?php

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

if (!function_exists('getPostCount')) {
    function getPostCount()
    {
        return DB::table('apnokaca_posts')
            ->where('is_deleted', 0)
            ->count();
    }
}

if (!function_exists('getCategoryCount')) {
    function getCategoryCount()
    {
        return DB::table('apnokaca_categories')->count();
    }
}

if (!function_exists('getSubscriberCount')) {
    function getSubscriberCount()
    {
        return DB::table('subscribe_users')->count();
    }
}

if (!function_exists('getBlogTotalViews')) {
    function getBlogTotalViews()
    {
        return DB::table('apno_ca_ka_view_blogs')->sum('view');
    }
}

if (!function_exists('getTotalBlogLikes')) {
    function getTotalBlogLikes()
    {
        return DB::table('like_blog_myitr')->sum('like');
    }
}

if (!function_exists('getTagCount')) {
    function getTagCount()
    {
        return DB::table('apnokaca_tags')->count();
    }
}

if (!function_exists('getCategories')) {
    function getCategories()
    {
        return DB::table('apnokaca_categories')
            ->whereDate('created_at', '<=', now())
            ->orderBy('created_at', 'desc')
            ->get();
    }

}


if (!function_exists('getCategoryPostCounts')) {
    function getCategoryPostCounts()
    {
        return DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->groupBy('c.name')
            ->select('c.name as category_name', DB::raw('COUNT(*) as count'))
            ->pluck('count', 'category_name');
    }
}











if (!function_exists('latestPosts')) {
    function latestPosts($limit = 4)
    {
        return DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
             ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->orderBy('p.created_at', 'desc')
            ->skip(4)
            ->take($limit)
            ->select('p.*', 'c.name as category_name')
            ->get();
    }
}

if (!function_exists('getLatestPosts')) {
    function getLatestPosts($limit = 1)
    {
        return DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
            ->leftJoin('apno_ca_ka_view_blogs as v', 'p.id', '=', 'v.post_id')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->orderBy('p.created_at', 'desc')
            ->select('p.*', 'c.name as category_name', 'v.view')
            ->take($limit)
            ->get();
    }
}


if (!function_exists('getSmallPosts')) {
    function getSmallPosts($limit = 3)
    {
        $latestPostIds = getLatestPosts()->pluck('id')->toArray();
        return DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
            ->leftJoin('apno_ca_ka_view_blogs as v', 'p.id', '=', 'v.post_id')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->whereNotIn('p.id', $latestPostIds)
            ->orderBy('p.created_at', 'desc')
            ->select('p.*', 'c.name as category_name', 'v.view')
            ->take($limit)
            ->get();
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
        ];
        return $colors[$category] ?? 'secondary';
    }
}

if (!function_exists('getHighlightedPosts')) {
    function getHighlightedPosts()
    {
        return \DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
            ->leftJoin('apno_ca_ka_view_blogs as v', 'p.id', '=', 'v.post_id')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->where('c.name', 'Budget')
            ->orderBy('p.published_at', 'desc')
            ->select(
                'p.*',
                'c.name as category_name',
                \DB::raw('COALESCE(v.view, 0) as view_count')
            )
            ->take(4)
            ->get();
    }
}


if (!function_exists('imcomePosts')) {
    function imcomePosts()
    {
        return \DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
            ->leftJoin('apno_ca_ka_view_blogs as v', 'p.id', '=', 'v.post_id')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->where('c.name', 'Income tax')
            ->orderBy('p.published_at', 'desc')
            ->select('p.*', 'c.name as category_name', \DB::raw('COALESCE(v.view, 0) as view_count'))
            ->take(3)
            ->get();
    }
}

if (!function_exists('gstPosts')) {
    function gstPosts()
    {
        return \DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
            ->leftJoin('apno_ca_ka_view_blogs as v', 'p.id', '=', 'v.post_id')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->where('c.name', 'Gst')
            ->orderBy('p.published_at', 'desc')
            ->select('p.*', 'c.name as category_name', \DB::raw('COALESCE(v.view, 0) as view_count'))
            ->take(3)
            ->get();
    }
}


if (!function_exists('budgetPosts')) {
    function budgetPosts()
    {
        return \DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
            ->leftJoin('apno_ca_ka_view_blogs as v', 'p.id', '=', 'v.post_id')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->where('c.name', 'Budget')
            ->orderBy('p.published_at', 'desc')
            ->select('p.*', 'c.name as category_name', \DB::raw('COALESCE(v.view, 0) as view_count'))
            ->take(3)
            ->get();
    }
}

if (!function_exists('financePosts')) {
    function financePosts()
    {
        return \DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
            ->leftJoin('apno_ca_ka_view_blogs as v', 'p.id', '=', 'v.post_id')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->where('c.name', 'Finance')
            ->orderBy('p.published_at', 'desc')
            ->select('p.*', 'c.name as category_name', \DB::raw('COALESCE(v.view, 0) as view_count'))
            ->take(3)
            ->get();
    }
}




if (!function_exists('getLatestFourPosts')) {
    function getLatestFourPosts()
    {
        return DB::table('apnokaca_posts')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
    }
}

if (!function_exists('getLatestFourComment')) {
    function getLatestFourComment()
    {
        return DB::table('blog_comment_apno_ka_ca')
            ->leftJoin('apnokaca_posts', 'apnokaca_posts.id', '=', 'blog_comment_apno_ka_ca.post_id')
            ->select(
                'blog_comment_apno_ka_ca.*',
                'apnokaca_posts.blog_title',
                'apnokaca_posts.slug',
                'apnokaca_posts.intro_image'
            )
            ->orderBy('blog_comment_apno_ka_ca.created_at', 'desc')
            ->take(4)
            ->get();
    }
}


// new



if (!function_exists('getTodayPostCount')) {
    function getTodayPostCount()
    {
        return DB::table('apnokaca_posts')
            ->whereDate('created_at', Carbon::today())
            ->count();
    }
}

if (!function_exists('getTodaySubscriberCount')) {
    function getTodaySubscriberCount()
    {
        return DB::table('subscribe_users')
            ->whereDate('created_at', Carbon::today())
            ->count();
    }
}

if (!function_exists('getTodayCommentCount')) {
    function getTodayCommentCount()
    {
        return DB::table('blog_comment_apno_ka_ca')
            ->whereDate('created_at', Carbon::today())
            ->count();
    }
}

if (!function_exists('getTodayLikeCount')) {
    function getTodayLikeCount()
    {
        return DB::table('like_blog_myitr')
            ->whereDate('created_at', Carbon::today())
            ->count();
    }
}


if (!function_exists('getCategoryWisePostCounts')) {
    function getCategoryWisePostCounts()
    {
        $categoryNames = ['Income tax', 'Compliance', 'Notice', 'Gst'];

        return DB::table('apnokaca_posts')
            ->leftJoin('apnokaca_categories', 'apnokaca_categories.id', '=', 'apnokaca_posts.category')
            ->whereIn('apnokaca_categories.name', $categoryNames)
            ->select('apnokaca_categories.name', DB::raw('COUNT(apnokaca_posts.id) as post_count'))
            ->groupBy('apnokaca_categories.name')
            ->pluck('post_count', 'apnokaca_categories.name')
            ->toArray();
    }
}


if (!function_exists('latestUpdates')) {
    function latestUpdates($limit = 4)
    {
        return DB::table('apnokaca_posts as p')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->orderBy('p.created_at', 'desc')
            ->take($limit)
            ->select('p.*')
            ->get();
    }
}


if (!function_exists('searchBlogs')) {
    function searchBlogs($keyword, $limit = 10)
    {
        return DB::table('apnokaca_posts as p')
            ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
            ->leftJoin('apno_ca_ka_view_blogs as v', 'p.id', '=', 'v.post_id')
            ->where('p.status', 1)
            ->where('p.is_deleted', 0)
            ->where(function ($query) use ($keyword) {
                $query->where('p.blog_title', 'LIKE', "%{$keyword}%")
                      ->orWhere('p.content', 'LIKE', "%{$keyword}%")
                      ->orWhere('c.name', 'LIKE', "%{$keyword}%");
            })
            ->orderBy('p.created_at', 'desc')
            ->select(
                'p.id',
                'p.blog_title', // Explicitly select blog_title
                'p.slug',
                'p.created_at',
                'p.intro_image',
                'c.name as category_name',
                DB::raw('COALESCE(v.view, 0) as view_count')
            )
            ->take($limit)
            ->get();
    }
}
