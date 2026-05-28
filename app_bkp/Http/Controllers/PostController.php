<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('apnokaca_posts as p')
        ->leftJoin('apnokaca_categories as c', 'p.category', '=', 'c.id')
        ->select('p.*', 'c.name as category_name')
        ->where('p.is_deleted', 0);

        if ($request->has('search')) {
            $query->where('blog_title', 'LIKE', '%' . $request->search . '%');
        }

        $posts = $query->orderBy('published_at', 'desc')->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function post_form()
    {
        $category= DB::table('apnokaca_categories')->get();
        $tags= DB::table('apnokaca_tags')->get();
        return view('posts.form', compact('category','tags'));
    }

    public function edit($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);

         $post = DB::table('apnokaca_posts')->where('id', $id)->first();

         if (!$post) {
            return redirect()->route('post.index')->with('error', 'Post not found!');
        }


        $category = DB::table('apnokaca_categories')->get();
        $post_tags = DB::table('apnokaca_tags')->get();

        return view('posts.edit', compact('post', 'category', 'post_tags'));
    }



    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'blog_title' => 'required|string|max:255',
    //         'slug' => 'nullable|string|max:255',
    //         'blog_heading' => 'required|string|max:255',
    //         'created_by_alias' => 'required|string|max:255',
    //         'synopsis' => 'required|string',
    //         'content' => 'required|string',
    //         'category' => 'required',
    //         'type' => 'required|string',
    //         'status' => 'required',
    //         'published_at' => 'nullable|date',
    //         'meta_title' => 'nullable|string|max:255',
    //         'meta_keywords' => 'nullable|string|max:255',
    //         'meta_description' => 'nullable|string|max:255',
    //         'intro_image' => 'nullable|string',
    //         'image' => 'nullable|string',
    //         'meta_image' => 'nullable|string',
    //     ]);

    //     DB::table('apnokaca_posts')->insert([
    //         'blog_title' => $request->blog_title,
    //         'slug' => $request->slug,
    //         'blog_heading' => $request->blog_heading,
    //         'created_by_alias' => $request->created_by_alias,
    //         'synopsis' => $request->synopsis,
    //         'content' => $request->content,
    //         'intro_image' => $request->intro_image,
    //         'image' => $request->image,
    //         'meta_image' => $request->meta_image,
    //         'category' => $request->category,
    //         'type' => $request->type,
    //         'tags' => $request->tags,
    //         'status' => $request->status,
    //         'published_at' => $request->published_at,
    //         'meta_title' => $request->meta_title,
    //         'meta_keywords' => $request->meta_keywords,
    //         'meta_description' => $request->meta_description,
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ]);

    //     return redirect()->route('post.index')->with('success', 'Post created successfully!');
    // }

        public function store(Request $request)
            {
                $request->validate([
                    'blog_title' => 'required|string|max:255',
                    'slug' => 'nullable|string|max:255',
                    'blog_heading' => 'required|string|max:255',
                    'created_by_alias' => 'required|string|max:255',
                    'synopsis' => 'required|string',
                    'content' => 'required|string',
                    'category' => 'required',
                    // 'type' removed
                    'status' => 'required',
                    'published_at' => 'nullable|date',
                    'meta_title' => 'nullable|string|max:255',
                    'meta_keywords' => 'nullable|string|max:255',
                    'meta_description' => 'nullable|string|max:255',
                    'intro_image' => 'nullable|image',
                    'image' => 'nullable|image',
                    'meta_image' => 'nullable|image',
                ]);

                // Upload images to 'posts_images' folder
                $introImagePath = $request->file('intro_image')?->store('posts_images', 'public');
                $imagePath = $request->file('image')?->store('posts_images', 'public');
                $metaImagePath = $request->file('meta_image')?->store('posts_images', 'public');

                DB::table('apnokaca_posts')->insert([
                    'blog_title' => $request->blog_title,
                    'slug' => $request->slug,
                    'blog_heading' => $request->blog_heading,
                    'created_by_alias' => $request->created_by_alias,
                    'synopsis' => $request->synopsis,
                    'content' => $request->content,
                    'intro_image' => $introImagePath,
                    'image' => $imagePath,
                    'meta_image' => $metaImagePath,
                    'category' => $request->category,
                    // 'type' removed
                    'tags' => $request->tags,
                    'status' => $request->status,
                    'published_at' => $request->published_at,
                    'meta_title' => $request->meta_title,
                    'meta_keywords' => $request->meta_keywords,
                    'meta_description' => $request->meta_description,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return redirect()->route('post.index')->with('success', 'Post created successfully!');
            }


// public function update(Request $request, $encryptedId)
// {
//     try {
//         $id = Crypt::decryptString($encryptedId);
//     } catch (\Exception $e) {
//         return redirect()->route('post.index')->with('error', 'Invalid ID provided.');
//     }

//     $post = DB::table('apnokaca_posts')->where('id', $id)->first();
//     if (!$post) {
//         return redirect()->route('post.index')->with('error', 'Post not found.');
//     }

//     $request->validate([
//         'blog_title' => 'required|string|max:255',
//         'slug' => 'nullable|string|max:255',
//         'blog_heading' => 'required|string|max:255',
//         'created_by_alias' => 'required|string|max:255',
//         'synopsis' => 'required|string',
//         'content' => 'required|string',
//         'category' => 'required|integer',
//         'type' => 'required|string',
//         'tags' => 'nullable|string',
//         'status' => 'required|integer',
//         'published_at' => 'nullable|date',
//         'meta_title' => 'nullable|string|max:255',
//         'meta_keywords' => 'nullable|string|max:255',
//         'meta_description' => 'nullable|string|max:255',
//         'intro_image' => 'nullable|string',
//         'image' => 'nullable|string',
//         'meta_image' => 'nullable|string',
//     ]);

//     DB::table('apnokaca_posts')->where('id', $id)->update([
//         'blog_title' => $request->blog_title,
//         'slug' => $request->slug,
//         'blog_heading' => $request->blog_heading,
//         'created_by_alias' => $request->created_by_alias,
//         'synopsis' => $request->synopsis,
//         'content' => $request->content,
//         'intro_image' => $request->intro_image ?: $post->intro_image,
//         'image' => $request->image ?: $post->image,
//         'meta_image' => $request->meta_image ?: $post->meta_image,
//         'category' => $request->category,
//         'type' => $request->type,
//         'tags' => $request->tags,
//         'status' => $request->status,
//         'published_at' => $request->published_at,
//         'meta_title' => $request->meta_title,
//         'meta_keywords' => $request->meta_keywords,
//         'meta_description' => $request->meta_description,
//         'updated_at' => now(),
//     ]);

//     return redirect()->route('post.index')->with('success', 'Post updated successfully!');
// }

public function update(Request $request, $encryptedId)
{
    try {
        $id = Crypt::decryptString($encryptedId);
    } catch (\Exception $e) {
        return redirect()->route('post.index')->with('error', 'Invalid ID provided.');
    }

    $post = DB::table('apnokaca_posts')->where('id', $id)->first();
    if (!$post) {
        return redirect()->route('post.index')->with('error', 'Post not found.');
    }

    $request->validate([
        'blog_title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255',
        'blog_heading' => 'required|string|max:255',
        'created_by_alias' => 'required|string|max:255',
        'synopsis' => 'required|string',
        'content' => 'required|string',
        'category' => 'required|integer',
        // 'type' => 'required|string',
        'tags' => 'nullable|string',
        'status' => 'required|integer',
        'published_at' => 'nullable|date',
        'meta_title' => 'nullable|string|max:255',
        'meta_keywords' => 'nullable|string|max:255',
        'meta_description' => 'nullable|string|max:255',
        'intro_image' => 'nullable|image',
        'image' => 'nullable|image',
        'meta_image' => 'nullable|image',
    ]);

    $introImagePath = $request->file('intro_image')?->store('posts_images', 'public') ?? $post->intro_image;
    $imagePath = $request->file('image')?->store('posts_images', 'public') ?? $post->image;
    $metaImagePath = $request->file('meta_image')?->store('posts_images', 'public') ?? $post->meta_image;

    DB::table('apnokaca_posts')->where('id', $id)->update([
        'blog_title' => $request->blog_title,
        'slug' => $request->slug,
        'blog_heading' => $request->blog_heading,
        'created_by_alias' => $request->created_by_alias,
        'synopsis' => $request->synopsis,
        'content' => $request->content,
        'intro_image' => $introImagePath,
        'image' => $imagePath,
        'meta_image' => $metaImagePath,
        'category' => $request->category,
        // 'type' => $request->type,
        'tags' => $request->tags,
        'status' => $request->status,
        'published_at' => $request->published_at,
        'meta_title' => $request->meta_title,
        'meta_keywords' => $request->meta_keywords,
        'meta_description' => $request->meta_description,
        'updated_at' => now(),
    ]);

    return redirect()->route('post.index')->with('success', 'Post updated successfully!');
}



    public function destroy($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);

        $post = DB::table('apnokaca_posts')->where('id', $id)->first();
        if (!$post) {
            return redirect()->route('post.index')->with('error', 'Post not found.');
        }

        DB::table('apnokaca_posts')->where('id', $id)->update(['is_deleted' => 1]);

        return redirect()->route('post.index')->with('error', 'Post moved to trash successfully!');
    }

    public function view_trash(Request $request)
    {
        $query = DB::table('apnokaca_posts')->where('is_deleted', 1);

        if ($request->has('search')) {
            $query->where('blog_title', 'LIKE', '%' . $request->search . '%');
        }

        $posts = $query->orderBy('updated_at', 'desc')->paginate(10);

        return view('posts.trash', compact('posts'));
    }

    public function restore($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);
        $post = DB::table('apnokaca_posts')->where('id', $id)->first();
        if (!$post) {
            return redirect()->route('post.index')->with('error', 'Post not found.');
        }
        DB::table('apnokaca_posts')->where('id', $id)->update(['is_deleted' => 0]);
        return redirect()->route('post.index')->with('success', 'Post restored successfully!');
    }
}
