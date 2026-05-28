<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use App\Models\SubscribeUser;


class FrontendController extends Controller
{
    public function view_income_tax(){
        $income_tax =  DB::table('apnokaca_posts')
        ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->where('apnokaca_posts.category', 'like', 'Income tax')
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like'
        )
        ->paginate(10);
        return view('pages.income_tax',compact('income_tax'));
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
        ->where('apnokaca_posts.category', 'like', 'Gst')
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like'
        )
        ->paginate(10);
        return view('pages.gst',compact('gst'));
    }

    public function view_finance(){
        $finance =  DB::table('apnokaca_posts')
        ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->where('apnokaca_posts.category', 'like', 'Finance')
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like'
        )
        ->paginate(10);
        return view('pages.finance',compact('finance'));
    }
    
    public function view_rbi(){
        $rbi =  DB::table('apnokaca_posts')
        ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->where('apnokaca_posts.category', 'like', 'RBI')
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like'
        )
        ->paginate(10);
        return view('pages.rbi',compact('rbi'));
    }

    

    public function view_budget(){
        $budget =  DB::table('apnokaca_posts')
        ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->where('apnokaca_posts.category', 'like', 'Budget')
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like'
        )
        ->paginate(10);
        return view('pages.budget',compact('budget'));
    }

    public function view_compliance()
{
    $compliance = DB::table('apnokaca_posts')
        ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->where('apnokaca_posts.category', 'like', 'Compliance')
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like'
        )
        ->paginate(10);

        // dd($compliance);
    return view('pages.compliance', compact('compliance'));
}

    public function view_notice(){
        $notice =  DB::table('apnokaca_posts')
        ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->where('apnokaca_posts.category', 'like', 'Notice')
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like'
        )
        ->paginate(10);
        return view('pages.notice',compact('notice'));
    }

    

    public function view_Pan_Aadhaar_News(){
        $pan =  DB::table('apnokaca_posts')
        ->leftJoin('apno_ca_ka_view_blogs', 'apnokaca_posts.id', '=', 'apno_ca_ka_view_blogs.post_id')
        ->where('apnokaca_posts.category', 'like', 'Pan & Aadhaar News')
        ->orderBy('apnokaca_posts.created_at', 'desc')
        ->select(
            'apnokaca_posts.*',
            'apno_ca_ka_view_blogs.view',
            'apno_ca_ka_view_blogs.like'
        )
        ->paginate(10);
        return view('pages.pan',compact('pan'));
    }

public function show_post($slug, $id)
{
    try {
        $decryptedId = Crypt::decrypt($id);
        $existing = DB::table('apno_ca_ka_view_blogs')->where('post_id', $decryptedId)->first();

        if ($existing) {
            DB::table('apno_ca_ka_view_blogs')
                ->where('post_id', $decryptedId)
                ->increment('view', 25);
        } else {
            DB::table('apno_ca_ka_view_blogs')->insert([
                'post_id' => $decryptedId,
                'view' => 25,
                'like' => 0,
            ]);
        }

        $post = DB::table('apnokaca_posts')
            ->where('id', $decryptedId)
            ->where('slug', $slug)
            ->first();

        if (!$post) {
            abort(404);
        }

        $recent_posts = DB::table('apnokaca_posts')
            ->where('id', '!=', $decryptedId)
            ->orderBy('created_at', 'desc')
            ->select('blog_title', 'id', 'slug', 'intro_image', 'category')
            ->limit(3)
            ->get()
            ->map(function ($item) {
                $item->id = encrypt($item->id);
                return $item;
            });


        $related_posts = DB::table('apnokaca_posts')
            ->where('id', '!=', $decryptedId)
            ->where('category', $post->category)
            ->select('id', 'blog_title', 'intro_image', 'category', 'slug')
            ->limit(4)
            ->get()
            ->map(function ($item) {
                $item->id = encrypt($item->id);
                return $item;
            });

        $comment = DB::table('blog_comment_apno_ka_ca')
            ->where('post_id', $decryptedId)
            ->get();
        $commentCount = $comment->count();

        return view('pages.showposts', compact('post', 'recent_posts', 'related_posts', 'comment', 'commentCount'));

    } catch (DecryptException $e) {
        abort(404);
    }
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
    
        DB::table('blog_comment_apno_ka_ca')->insert([
            'name'       => $request->input('name'),
            'email'      => $request->input('email'),
            'comment'    => $request->input('comment'),
            'post_id'    => $postId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    
        return response()->json(['success' => true, 'message' => 'Comment submitted successfully!']);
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
