<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use App\Models\SubscribeUser;


class FrontendController extends Controller
{
 public function view_income_tax() {
    $income_tax = DB::table('apnokaca_posts')
        ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->leftJoin('apnokaca_categories as c', DB::raw('CAST(apnokaca_posts.category AS INTEGER)'), '=', 'c.id')
        ->where('c.name', 'Income tax')
        ->where('apnokaca_posts.status', 1)
        ->where('apnokaca_posts.is_deleted', 0)
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like',
            'c.name as category_name',
        )
        ->paginate(4);


        $meta = DB::table('apnokaca_meta')
        ->leftJoin('apnokaca_categories as c', 'apnokaca_meta.category_id', '=', 'c.id')
        ->where('c.name', 'Income tax')
        ->select('meta_title', 'meta_description', 'meta_tags')
        ->first();


    return view('pages.income_tax', compact('income_tax','meta'));
}




    public function privacy_policy(){
        return view('pages.privacy_policy');
    }

    public function author(){
        return view('pages.author');
    }

    public function Contact(){
        return view('pages.about');
    }

    public function view_gst(){
        $gst =  DB::table('apnokaca_posts')
        ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->leftJoin('apnokaca_categories as c', DB::raw('CAST(apnokaca_posts.category AS INTEGER)'), '=', 'c.id')
        ->where('c.name', 'Gst')
        ->where('apnokaca_posts.status', 1)
        ->where('apnokaca_posts.is_deleted', 0)
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like',
            'c.name as category_name'
        )
        ->paginate(10);

                $meta = DB::table('apnokaca_meta')
        ->leftJoin('apnokaca_categories as c', 'apnokaca_meta.category_id', '=', 'c.id')
        ->where('c.name', 'Gst')
        ->select('meta_title', 'meta_description', 'meta_tags')
        ->first();
        return view('pages.gst',compact('gst','meta'));
    }

    public function view_finance(){
        $finance = DB::table('apnokaca_posts')
    ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
      ->leftJoin('apnokaca_categories as c', DB::raw('CAST(apnokaca_posts.category AS INTEGER)'), '=', 'c.id')
    ->where('c.name', 'Finance')
        ->where('apnokaca_posts.status', 1)
        ->where('apnokaca_posts.is_deleted', 0)
    ->orderBy('apnokaca_posts.created_at', 'desc')
    ->select(
        'apnokaca_posts.*',
        'apno_ca_ka_view_blogs.view',
        'apno_ca_ka_view_blogs.like',
        'c.name as category_name'
    )
    ->paginate(10);

     $meta = DB::table('apnokaca_meta')
        ->leftJoin('apnokaca_categories as c', 'apnokaca_meta.category_id', '=', 'c.id')
        ->where('c.name', 'Finance')
        ->select('meta_title', 'meta_description', 'meta_tags')
        ->first();
        return view('pages.finance',compact('finance','meta'));
    }

    public function view_rbi(){
        $rbi =  DB::table('apnokaca_posts')
    ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
    ->leftJoin('apnokaca_categories as c', DB::raw('CAST(apnokaca_posts.category AS INTEGER)'), '=', 'c.id')
    ->where('c.name', 'RBI')
        ->where('apnokaca_posts.status', 1)
        ->where('apnokaca_posts.is_deleted', 0)
    ->orderBy('apnokaca_posts.created_at', 'desc')
    ->select(
        'apnokaca_posts.*',
        'apno_ca_ka_view_blogs.view',
        'apno_ca_ka_view_blogs.like',
        'c.name as category_name'
    )
        ->paginate(10);
        $meta = DB::table('apnokaca_meta')
        ->leftJoin('apnokaca_categories as c', 'apnokaca_meta.category_id', '=', 'c.id')
        ->where('c.name', 'RBI')
        ->select('meta_title', 'meta_description', 'meta_tags')
        ->first();
        return view('pages.rbi',compact('rbi','meta'));
    }



    public function view_budget(){
        $budget =  DB::table('apnokaca_posts')
    ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
    ->leftJoin('apnokaca_categories as c', DB::raw('CAST(apnokaca_posts.category AS INTEGER)'), '=', 'c.id')
    ->where('c.name', 'Budget')
        ->where('apnokaca_posts.status', 1)
        ->where('apnokaca_posts.is_deleted', 0)
    ->orderBy('apnokaca_posts.created_at', 'desc')
    ->select(
        'apnokaca_posts.*',
        'apno_ca_ka_view_blogs.view',
        'apno_ca_ka_view_blogs.like',
        'c.name as category_name'
    )
        ->paginate(4);
          $meta = DB::table('apnokaca_meta')
        ->leftJoin('apnokaca_categories as c', 'apnokaca_meta.category_id', '=', 'c.id')
        ->where('c.name', 'Budget')
        ->select('meta_title', 'meta_description', 'meta_tags')
        ->first();
        return view('pages.budget',compact('budget','meta'));
    }

    public function view_compliance()
{
    $compliance = DB::table('apnokaca_posts')
    ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->leftJoin('apnokaca_categories as c', DB::raw('CAST(apnokaca_posts.category AS INTEGER)'), '=', 'c.id')
    ->where('c.name', 'Compliance')
        ->where('apnokaca_posts.status', 1)
        ->where('apnokaca_posts.is_deleted', 0)
    ->orderBy('apnokaca_posts.created_at', 'desc')
    ->select(
        'apnokaca_posts.*',
        'apno_ca_ka_view_blogs.view',
        'apno_ca_ka_view_blogs.like',
        'c.name as category_name'
    )
        ->paginate(10);

        $meta = DB::table('apnokaca_meta')
        ->leftJoin('apnokaca_categories as c', 'apnokaca_meta.category_id', '=', 'c.id')
        ->where('c.name', 'Compliance')
        ->select('meta_title', 'meta_description', 'meta_tags')
        ->first();

        // dd($compliance);
    return view('pages.compliance', compact('compliance','meta'));
}

    public function view_notice(){
        $notice =  DB::table('apnokaca_posts')
         ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
    ->leftJoin('apnokaca_categories as c', DB::raw('CAST(apnokaca_posts.category AS INTEGER)'), '=', 'c.id')
    ->where('c.name', 'Notice')
        ->where('apnokaca_posts.status', 1)
        ->where('apnokaca_posts.is_deleted', 0)
    ->orderBy('apnokaca_posts.created_at', 'desc')
    ->select(
        'apnokaca_posts.*',
        'apno_ca_ka_view_blogs.view',
        'apno_ca_ka_view_blogs.like',
        'c.name as category_name'
    )
        ->paginate(10);
        return view('pages.notice',compact('notice'));
    }



    public function view_Pan_Aadhaar_News(){
        $pan =  DB::table('apnokaca_posts')
           ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
    ->leftJoin('apnokaca_categories as c', DB::raw('CAST(apnokaca_posts.category AS INTEGER)'), '=', 'c.id')
    ->where('c.name', 'Pan & Aadhaar News')
        ->where('apnokaca_posts.status', 1)
        ->where('apnokaca_posts.is_deleted', 0)
    ->orderBy('apnokaca_posts.created_at', 'desc')
    ->select(
        'apnokaca_posts.*',
        'apno_ca_ka_view_blogs.view',
        'apno_ca_ka_view_blogs.like',
        'c.name as category_name'
    )
        ->paginate(10);
         $meta = DB::table('apnokaca_meta')
        ->leftJoin('apnokaca_categories as c', 'apnokaca_meta.category_id', '=', 'c.id')
        ->where('c.name', 'Pan & Aadhaar News')
        ->select('meta_title', 'meta_description', 'meta_tags')
        ->first();
        return view('pages.pan',compact('pan','meta'));
    }

public function show_post($slug)
{

    $post = DB::table('apnokaca_posts as p')
        ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
        ->where('p.slug', $slug)
        ->select('p.*', 'c.name as category_name')
        ->first();

    if (!$post) {
        abort(404);
    }

    $existing = DB::table('apno_ca_ka_view_blogs')->where('post_id', $post->id)->first();
    if ($existing) {
        DB::table('apno_ca_ka_view_blogs')
            ->where('post_id', $post->id)
            ->increment('view', 25);
    } else {
        DB::table('apno_ca_ka_view_blogs')->insert([
            'post_id' => $post->id,
            'view' => 25,
            'like' => 0,
        ]);
    }

    $recent_posts = DB::table('apnokaca_posts as p')
        ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
        ->where('p.id', '!=', $post->id)
        ->orderBy('p.created_at', 'desc')
        ->select('p.blog_title', 'p.id', 'p.slug', 'p.intro_image', 'c.name as category_name','published_at')
        ->limit(3)
        ->get()
        ->map(function ($item) {
            $item->id = encrypt($item->id);
            return $item;
        });


    $related_posts = DB::table('apnokaca_posts as p')
        ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
        ->where('p.id', '!=', $post->id)
        ->where('p.category', $post->category)
        ->select('p.id', 'p.blog_title', 'p.intro_image', 'p.slug', 'p.content', 'p.published_at', 'c.name as category_name')
        ->limit(4)
        ->get()
        ->map(function ($item) {
            $item->id = encrypt($item->id);
            $wordCount = str_word_count(strip_tags($item->content));
            $item->read_time = ceil($wordCount / 200) . ' min read';
            return $item;
        });

        $comment = DB::table('blog_comment_apno_ka_ca')
        ->where('post_id', $post->id)
        ->where('status', 0)
        ->get();
        $commentCount = $comment->count();
        // dd($post);
        // dd($related_posts);

    return view('pages.showposts', compact('post', 'recent_posts', 'related_posts', 'comment', 'commentCount'));
}




    public function showCategory($slug, $id)
    {
        try {
            $decryptedId = decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $category = DB::table('apnokaca_categories')
            ->where('id', $decryptedId)
            ->where('slug', $slug)
            ->first();

        if (!$category) {
            abort(404);
        }


        return view('pages.showCategory', compact('category'));
    }

public function submitComment(Request $request, $postId)
{
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|max:255',
        'comment' => 'required|string',
    ]);

    // पहले चेक करें कि user पहले से इस पोस्ट पर comment कर चुका है या नहीं
    $exists = DB::table('blog_comment_apno_ka_ca')
        ->where('post_id', $postId)
        ->where('email', $request->input('email'))
        ->exists();

    if ($exists) {
        return response()->json([
            'success' => false,
            'message' => 'You have already commented on this post Kindly Wait For the Approval.'
        ], 409);
    }

    DB::table('blog_comment_apno_ka_ca')->insert([
        'name'       => $request->input('name'),
        'email'      => $request->input('email'),
        'comment'    => $request->input('comment'),
        'post_id'    => $postId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Comment submitted successfully! Kindly Wait For the Approval'
    ]);
}


    public function updateLike(Request $request)
    {
        $postId = $request->post_id;

        $likeRecord = DB::table('like_blog_myitr')->where('post_id', $postId)->first();

        if ($likeRecord) {

            DB::table('like_blog_myitr')->where('post_id', $postId)->increment('like');
            $newLikeCount = $likeRecord->like + 1;
        } else {

            DB::table('like_blog_myitr')->insert([
                'post_id' => $postId,
                'like' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $newLikeCount = 1;
        }

        return response()->json(['likes' => $newLikeCount]);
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

        SubscribeUser::create([
            'email' => $request->email
        ]);

        return back()->with('success', 'Thank you for subscribing!');
    }


}