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
                'title' => $item->blog_title,
                'slug' => $item->slug,
                'category' => $item->categoryRelation->name ?? 'General',
                'created_at' => $item->published_at,
                'view_count' => $item->view_count ?? 0,
                'intro_image' => $item->intro_image,
                'url' => url('/posts/' . $item->slug),
            ];
        });

        return response()->json($formatted->toArray());

    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'results' => []
        ], 500);
    }
}

 public function get_blog(Request $request)
 {
    $getHeaders = apache_request_headers();
    // echo json_encode($getHeaders);die;
    if((isset($getHeaders['X-Token'])) && ($getHeaders['X-Token'] != '')){
        if($getHeaders['X-Token'] == 'rJ2GN4j6uO6Vng8NmQTz5zFcgD0rokj5csfmLuRo'){
            $query = DB::table('tbl_blog AS ttt')->select('ttt.uniqueId','ttt.title','ttt.heading','ttt.title_alias','ttt.synopsis','ttt.createdOn','ttt.introImage', 'vr.categoryName as parent_cat', 'ur.userId', 'ur.firstName', 'ur.lastName','ur.profile_picture',);
        $query->Join('tbl_users AS ur', 'ur.userId', '=', 'ttt.auther');
        $query->leftJoin('tbl_terms_types AS vr', 'ttt.vCategoryIds', '=', 'vr.uniquId');
        $query->where('ttt.isTrashed', 0);
        $query->where('ttt.status', 1);
        // $query->where('vr.parentType', 2);
        // if (isset($p["termId"])) {
        //     $query->where('vr.termId', $p["termId"]);
        // }
        // $query->distinct('vr.categoryName');
        $query->orderBy('ttt.uniqueId', 'DESC');
        // $query->limit('10');
        $result = $query->paginate(10);
        // return $result;
        if(count($result) > 0){
            $data['data'] = $result;
            $data['status'] = 200;
            // $data['message'] = 'Token not same authorize';
        }else{
            $data['status'] = 400;
            $data['message'] = 'something went wrong';  
        }
       
        }else{
            $data['status'] = 400;
            $data['message'] = 'Token not same authorize';
        }
    }else{
        $data['status'] = 400;
        $data['message'] = 'Token is not vaild';
    }
    // print_r($data);die;
    echo json_encode($data);
  
 }
 public function get_blog_data($p = '')
    {
        // print_r($p);die;
        $getHeaders = apache_request_headers();
    // echo json_encode($getHeaders);die;
    if((isset($getHeaders['X-Token'])) && ($getHeaders['X-Token'] != '')){
        if($getHeaders['X-Token'] == 'rJ2GN4j6uO6Vng8NmQTz5zFcgD0rokj5csfmLuRo'){
        $query = DB::table('tbl_terms_types AS vr')->select('ttt.uniqueId','ttt.title','ttt.title_alias');
        $query->leftJoin('tbl_blog AS ttt', 'ttt.vCategoryIds', '=', 'vr.uniquId');
        $query->Join('tbl_users AS ur', 'ur.userId', '=', 'ttt.auther');
        $query->where('ttt.isTrashed', 0);
        $query->where('ttt.status', 1);
        $query->where('vr.parentType', 2);
        $query->distinct('vr.categoryName');
        $query->orderBy('ttt.uniqueId', 'desc');
        $query->where('ttt.domain_source', 7);
        $result = $query->limit(5)->get();
      
        if(count($result) > 0){
            $data['data'] = $result;
            $data['status'] = 200;
            // $data['message'] = 'Token not same authorize';
        }else{
            $data['status'] = 400;
            $data['message'] = 'something went wrong';  
        }
       
        }else{
            $data['status'] = 400;
            $data['message'] = 'Token not same authorize';
        }
    }else{
        $data['status'] = 400;
        $data['message'] = 'Token is not vaild';
    }
    // print_r($data);die;
    echo json_encode($data);
    }

   public function bigpost_myitronline(Request $request)
{
 $getHeaders = apache_request_headers();
 if((isset($getHeaders['X-Token'])) && ($getHeaders['X-Token'] != '')){
        if($getHeaders['X-Token'] == 'rJ2GN4j6uO6Vng8NmQTz5zFcgD0rokj5csfmLuRo'){
    // print_r($authHeader);die;

    // if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    //     return response()->json([
    //         'status'  => false,
    //         'message' => 'Bearer token missing'
    //     ], 401);
    // }

    // $providedToken = $matches[1];

    // $validToken = 'SuperDuper@MyitrOnline-2122';

    // if ($providedToken !== $validToken) {
    //     return response()->json([
    //         'status'  => false,
    //         'message' => 'Invalid bearer token'
    //     ], 401);
    // }

    $posts = DB::table('apnokaca_posts as p')
        ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
        ->select(
            'p.id',
            'p.blog_title',
            'p.slug',
            'p.synopsis',
            'p.image',
            'p.created_at',
            'p.created_by_alias as auther_name',
            'c.name as category_name'
        )
        ->where('p.is_deleted', 0)
        ->where('p.status', 1)
        ->orderBy('p.created_at', 'desc')
        ->limit(8)
        ->get();
        
   if(count($posts) > 0){
            $data['data'] = $posts;
            $data['status'] = 200;
            // $data['message'] = 'Token not same authorize';
        }else{
            $data['status'] = 400;
            $data['message'] = 'something went wrong';  
        }
       
        }else{
            $data['status'] = 400;
            $data['message'] = 'Token not same authorize';
        }
    }else{
        $data['status'] = 400;
        $data['message'] = 'Token is not vaild';
    }
    // print_r($data);die;
    echo json_encode($data);
}

public function smallPosts()
    {
        $posts = ApnokacaPost::with(['categoryRelation:id,name', 'viewData:id,post_id,view'])
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->latest('created_at')
            ->take(4)
            ->get([
                'id',
                'blog_title',
                'slug',
                'intro_image',
                'published_at',
                'category',
                'created_at'
            ])
            ->map(fn ($post) => mapPostData($post));

        return response()->json([
            'status' => true,
            'count'  => $posts->count(),
            'posts'  => $posts
        ], 200);
    }

    public function showBudget($slug)
    {
        $budget = DB::table('budget_2026')
            ->where('slug', $slug)
            ->where('status', 1)
            ->first();

        if (!$budget) {
            return response()->json([
                'status'  => false,
                'message' => 'Budget not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $budget
        ], 200);
    }

     public function budgetList(Request $request)
        {
            $budgets = DB::table('budget_2026')
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->paginate(100);

            return response()->json([
                'status' => true,
                'data'   => $budgets->items(),
                'pagination' => [
                    'current_page' => $budgets->currentPage(),
                    'per_page'     => $budgets->perPage(),
                    'total_pages'  => $budgets->lastPage(),
                    'total_items'  => $budgets->total(),
                ]
            ], 200);
        }    
    

}

