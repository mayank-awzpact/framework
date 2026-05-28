<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    // public function bigpost()
    // {
    //     $posts = DB::table('apnokaca_posts')
    //         ->where('apnokaca_posts.is_deleted', 0)
    //         ->orderBy('apnokaca_posts.published_at', 'desc')
    //         ->limit(4)
    //         ->select(
    //             'apnokaca_posts.id',
    //             'apnokaca_posts.blog_title',
    //             'apnokaca_posts.created_by_alias',
    //             'apnokaca_posts.intro_image',
    //             'apnokaca_posts.category',
    //             'apnokaca_posts.published_at',
    //             // DB::raw("TO_CHAR(apnokaca_posts.published_at, 'DD-MM-YYYY') as published_at")
    //         )
    //         ->get();

    //     return response()->json([
    //         'status' => 'success',
    //         'posts' => $posts
    //     ], 200);
    // }


    public function bigpost(Request $request)
{
    $authHeader = $request->header('Authorization');

    if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        return response()->json([
            'status' => 'unauthorized',
            'message' => 'Bearer token missing'
        ], 401);
    }

    $providedToken = $matches[1];


    $validToken = 'SuperDuper@MyitrOnline-2122';

    if ($providedToken !== $validToken) {
        return response()->json([
            'status' => 'unauthorized',
            'message' => 'Invalid token'
        ], 401);
    }

    $posts = DB::table('apnokaca_posts')
        ->where('apnokaca_posts.is_deleted', 0)
        ->orderBy('apnokaca_posts.published_at', 'desc')
        ->limit(4)
        ->select(
            'apnokaca_posts.id',
            'apnokaca_posts.blog_title',
            'apnokaca_posts.created_by_alias',
            'apnokaca_posts.intro_image',
            'apnokaca_posts.category',
            'apnokaca_posts.published_at'
        )
        ->get();

    return response()->json([
        'status' => 'success',
        'posts' => $posts
    ], 200);
}

    public function mini_post()
{
    $posts = DB::table('apnokaca_posts')
        ->where('apnokaca_posts.is_deleted', 0)
        ->orderBy('apnokaca_posts.published_at', 'desc')
        ->skip(1)
        ->take(4)
        ->select(
            'apnokaca_posts.id',
            'apnokaca_posts.blog_title',
            'apnokaca_posts.created_by_alias',
            'apnokaca_posts.intro_image',
            'apnokaca_posts.category',
            DB::raw("TO_CHAR(apnokaca_posts.published_at, 'DD-MM-YYYY') as published_at")
        )
        ->get();

    return response()->json([
        'status' => 'success',
        'posts' => $posts
    ], 200);
}

public function getCategories()
{
    $categories = DB::table('apnokaca_categories')
        ->orderBy('created_at', 'desc')
        ->select('name','image','id')
        ->get();

    return response()->json([
        'status' => 'success',
        'categories' => $categories
    ], 200);
}

public function trending_highlight()
{
    $posts = DB::table('apnokaca_posts')
        ->where('apnokaca_posts.is_deleted', 0)
        ->orderBy('apnokaca_posts.published_at', 'desc')
        ->select('apnokaca_posts.blog_title', 'apnokaca_posts.id')
        ->limit(5)
        ->get();

    return response()->json([
        'status' => 'success',
        'posts' => $posts
    ], 200);
}


public function trending_highlight_posts()
{
    $categories = DB::table('apnokaca_posts')
        ->orderBy('created_at', 'desc')
        ->select( 'apnokaca_posts.id',
        'apnokaca_posts.blog_title',
        'apnokaca_posts.created_by_alias',
        'apnokaca_posts.intro_image',
        'apnokaca_posts.category',
        DB::raw("TO_CHAR(apnokaca_posts.published_at, 'DD-MM-YYYY') as published_at") )
        ->limit(8)
        ->get();

    return response()->json([
        'status' => 'success',
        'categories' => $categories
    ], 200);
}

public function getPosts($id)
{
    $posts = DB::table('apnokaca_posts')
        ->where('id', $id)
        ->select(
            'apnokaca_posts.id',
            'apnokaca_posts.blog_title',
            'apnokaca_posts.created_by_alias',
            'apnokaca_posts.image',
            'apnokaca_posts.category',
            'apnokaca_posts.published_at',
            'apnokaca_posts.tags',
            'apnokaca_posts.content',
            'apnokaca_posts.synopsis',
            'apnokaca_posts.blog_heading',
        )
        ->first();

    if (!$posts) {
        return response()->json([
            'status' => 'error',
            'message' => 'Post not found'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'post' => $posts
    ], 200);
}

public function getGst()
    {
        $gst = DB::table('apnokaca_posts')
        ->whereRaw("LOWER(category) LIKE 'gst'")
        ->orderBy('published_at', 'desc')
        ->paginate(10);

        if ($gst->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No GST gst found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'gst' => $gst->items(),
            'pagination' => [
                'current_page' => $gst->currentPage(),
                'total_pages' => $gst->lastPage(),
                'total_items' => $gst->total(),
                'per_page' => $gst->perPage(),
            ]
        ], 200);
    }

   public function Header_Categories()
{
    $categories = DB::table('apnokaca_categories')
        ->select('id', 'name')
        ->orderBy('id', 'asc')
        ->get();

    return response()->json([
        'status' => 'success',
        'categories' => $categories
    ], 200);
}


// public function getPostsByCategoryId(Request $request)
// {
//     $id = $request->query('id');

//     $category = DB::table('apnokaca_categories')
//         ->where('id', $id)
//         ->value('name');

//     if (!$category) {
//         return response()->json([
//             'status' => 'error',
//             'message' => 'Category not found'
//         ], 404);
//     }

//     $posts = DB::table('apnokaca_posts')
//         ->where('category', $category)
//         ->where('is_deleted', 0)
//         ->orderBy('published_at', 'desc')
//         ->get();

//     return response()->json([
//         'status' => 'success',
//         'category' => $category,
//         'posts' => $posts
//     ]);
// }


public function getPostsByCategoryId($id)
{
    $category = DB::table('apnokaca_categories')
        ->where('id', $id)
        ->value('name');

    if (!$category) {
        return response()->json([
            'status' => 'error',
            'message' => 'Category not found'
        ], 404);
    }

    $posts = DB::table('apnokaca_posts')
        ->where('category', $category)
        ->where('is_deleted', 0)
        ->orderBy('published_at', 'desc')
        ->select(
            'id',
            'blog_title',
            'created_by_alias',
            'image',
            'category',
            'published_at',
            'tags',
            'content',
            'synopsis',
            'blog_heading'
        )
        ->get();

    return response()->json([
        'status' => 'success',
        'category' => $category,
        'posts' => $posts
    ], 200);
}

public function getPostDetails($id)
{
    $post = DB::table('apnokaca_posts')
        ->where('id', $id)
        ->where('is_deleted', 0)
        ->select(
            'id',
            'blog_title',
            'created_by_alias',
            'image',
            'category',
            'published_at',
            'tags',
            'content',
            'synopsis',
            'blog_heading'
        )
        ->first();

    if (!$post) {
        return response()->json([
            'status' => 'error',
            'message' => 'Post not found or deleted'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'post' => $post
    ], 200);
}



// public function search(Request $request)
// {
//     try {
//         $query = $request->input('query');
//         if (!$query || strlen($query) < 3) {
//             return response()->json([
//                 'status' => 'error',
//                 'message' => 'Query must be at least 3 characters.'
//             ], 422);
//         }

//         $results = searchBlogs($query, 10);

//         $formatted = $results->map(function ($item) {
//             return [
//                 'id' => $item->id,
//                 'title' => $item->blog_title,
//                 'slug' => $item->slug ?? null,
//                 'category' => $item->category_name ?? 'General',
//                 'created_at' => $item->created_at,
//                 'view_count' => $item->view_count,
//                 'intro_image' => $item->intro_image ?? null,
//                 'url' => url('/posts/' . ($item->slug ?? $item->id)),
//             ];
//         });

//         return response()->json([
//             'status' => 'success',
//             'results' => $formatted
//         ]);
//     } catch (\Throwable $e) {
//         return response()->json([
//             'status' => 'error',
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }


 public function search(Request $request)
    {
        try {
            $query = $request->input('query');
            if (!$query || strlen($query) < 3) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Query must be at least 3 characters.',
                    'results' => []
                ], 422);
            }

            $results = searchBlogs($query, 10);

            $formatted = $results->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->blog_title, // Using blog_title from database
                    'slug' => $item->slug ?? null,
                    'category' => $item->category_name ?? 'General',
                    'created_at' => $item->created_at,
                    'view_count' => $item->view_count ?? 0,
                    'intro_image' => $item->intro_image ?? null,
                    'url' => url('/posts/' . ($item->slug ?? $item->id)),
                ];
            });

            // Return the formatted results directly as array for frontend compatibility
            return response()->json($formatted->toArray());

        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'results' => []
            ], 500);
        }
    }

}

