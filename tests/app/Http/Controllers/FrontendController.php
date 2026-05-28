<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApnokacaPost;
use App\Models\ApnokacaCategory;
use App\Models\ApnokacaMeta;
use App\Models\ApnoCaKaViewBlog;
use App\Models\BlogCommentApnoKaCa;
use App\Models\LikeBlogMyitr;
use App\Models\SubscribeUser;

class FrontendController extends Controller
{

    public function view_income_tax()
    {
        return $this->viewCategoryPage('Income tax', 'pages.income_tax', 4);
    }

    public function view_gst()
    {
        return $this->viewCategoryPage('Gst', 'pages.gst', 10);
    }

    public function view_finance()
    {
        return $this->viewCategoryPage('Finance', 'pages.finance', 10);
    }

    public function view_rbi()
    {
        return $this->viewCategoryPage('RBI', 'pages.rbi', 10);
    }

    public function view_budget()
    {
        return $this->viewCategoryPage('Budget', 'pages.budget', 4);
    }

    public function view_compliance()
    {
        return $this->viewCategoryPage('Compliance', 'pages.compliance', 10);
    }

    public function view_notice()
    {
        return $this->viewCategoryPage('Notice', 'pages.notice', 10);
    }

    public function view_Pan_Aadhaar_News()
    {
        return $this->viewCategoryPage('Pan & Aadhaar News', 'pages.pan', 10);
    }


    private function viewCategoryPage($categoryName, $viewPath, $perPage = 10)
    {

        $category = ApnokacaCategory::where('name', $categoryName)->firstOrFail();

       $posts = ApnokacaPost::with(['category', 'viewData'])
        ->where('status', 1)
        ->where('is_deleted', 0)
        ->where('category', $category->id)
        ->orderByDesc('created_at')
        ->paginate($perPage);


        $meta = ApnokacaMeta::where('category_id', $category->id)->first();



// dd($posts, $meta, $category);

        return view($viewPath, compact('posts', 'meta', 'category'));
    }


    public function privacy_policy()
    {
        return view('pages.privacy_policy');
    }

    public function author()
    {
        return view('pages.author');
    }

    public function Contact()
    {
        return view('pages.about');
    }


    public function show_post($slug)
    {

        $post = ApnokacaPost::with('category')->where('slug', $slug)->firstOrFail();

        $category = $post->category instanceof \App\Models\ApnokacaCategory
            ? $post->category
            : \App\Models\ApnokacaCategory::find($post->category);

        $meta = $category
            ? \App\Models\ApnokacaMeta::where('category_id', $category->id)->first()
            : null;

        $view = \App\Models\ApnoCaKaViewBlog::firstOrCreate(
            ['post_id' => $post->id],
            ['view' => 0, 'like' => 0]
        );
        $view->increment('view', 25);

        $recent_posts = \App\Models\ApnokacaPost::with('category')
            ->select('id','slug', 'blog_title','category')
            ->where('id', '!=', $post->id)
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->latest()
            ->take(3)
            ->get()
            ->map(fn($p) => tap($p, fn($p) => $p->id = encrypt($p->id)));

        $related_posts = \App\Models\ApnokacaPost::with('category')
            ->select('id', 'intro_image', 'slug', 'blog_title', 'category')
            ->where('id', '!=', $post->id)
            ->where('category', $category?->id)
            ->where('status', 1)
            ->where('is_deleted', 0)
            ->take(4)
            ->get()
            ->map(function ($item) {
                $item->id = encrypt($item->id);
                $wordCount = str_word_count(strip_tags($item->content));
                $item->read_time = ceil($wordCount / 200) . ' min read';
                return $item;
            });

        $comment = \App\Models\BlogCommentApnoKaCa::where('post_id', $post->id)
            ->where('status', 0)
            ->get();

        $commentCount = $comment->count();


        return view('pages.showposts', compact(
            'post',
            'meta',
            'category',
            'recent_posts',
            'related_posts',
            'comment',
            'commentCount'
        ));
    }





    public function showCategory($slug, $id)
    {
        try {
            $decryptedId = decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $category = ApnokacaCategory::where('id', $decryptedId)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.showCategory', compact('category'));
    }


    public function submitComment(Request $request, $postId)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'comment' => 'required|string',
        ]);

        $exists = BlogCommentApnoKaCa::where('post_id', $postId)
            ->where('email', $request->email)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'You have already commented on this post. Kindly wait for approval.'
            ], 409);
        }

        BlogCommentApnoKaCa::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'comment' => $request->comment,
            'post_id' => $postId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment submitted successfully! Kindly wait for approval.'
        ]);
    }


    public function updateLike(Request $request)
    {
        $postId = $request->post_id;

        $like = LikeBlogMyitr::firstOrCreate(['post_id' => $postId], ['like' => 0]);
        $like->increment('like');

        return response()->json(['likes' => $like->like]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $existing = SubscribeUser::where('email', $request->email)->first();

        if ($existing) {
            return back()->with('error', 'You are already subscribed!');
        }

        SubscribeUser::create(['email' => $request->email]);

        return back()->with('success', 'Thank you for subscribing!');
    }
}
