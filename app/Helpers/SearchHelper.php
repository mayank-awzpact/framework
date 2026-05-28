<?php

use Illuminate\Support\Facades\DB;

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
                      ->orWhere('c.name', 'LIKE', "%{$keyword}%");
            })
            ->orderBy('p.created_at', 'desc')
            ->select(
                'p.*',
                'c.name as category_name',
                DB::raw('COALESCE(v.view, 0) as view_count')
            )
            ->take($limit)
            ->get();
    }
}
