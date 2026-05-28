<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class CommentController extends Controller
{
 
    public function index(Request $request)
    {
        $query = DB::table('blog_comment_apno_ka_ca')
            ->leftJoin('apnokaca_posts', 'apnokaca_posts.id', '=', 'blog_comment_apno_ka_ca.post_id')
            ->select('blog_comment_apno_ka_ca.*', 'apnokaca_posts.blog_title');
    
        if ($request->has('search')) {
            $query->where('apnokaca_posts.blog_title', 'LIKE', '%' . $request->search . '%');
        }
    
        $comments = $query->orderBy('blog_comment_apno_ka_ca.created_at', 'desc')->paginate(10);
    // dd($comments);
        return view('comment.index', compact('comments'));
    }
 
    
    public function update(Request $request, $id)
{
    try {
        $commentId = Crypt::decryptString($id);

        DB::table('blog_comment_apno_ka_ca')
            ->where('id', $commentId)
            ->update(['status' => $request->status]);

        return redirect()->route('comment.index')->with('success', 'Comment status updated successfully.');
    } catch (\Exception $e) {
        return redirect()->route('comment.index')->with('error', 'Failed to update comment status.');
    }
}


}
