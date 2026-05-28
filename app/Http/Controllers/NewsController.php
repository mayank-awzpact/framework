<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class NewsController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $news = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->select(
            'myitr_news.*',
            'news_categories.name as category_name'
        )
        ->when($search, function ($q) use ($search) {
            $q->where('myitr_news.news_title', 'like', "%$search%");
        })
        ->orderBy('myitr_news.id', 'DESC')
        ->paginate(10);

    return view('apno_ka_news.news.index', compact('news'));
}


    public function form()
    {
        $categories= DB::table('news_categories')->get();
        return view('apno_ka_news.news.form', compact('categories'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'news_title'       => 'required|string|max:255',
    //         'slug'             => 'nullable|string|max:255',
    //         'news_heading'     => 'required|string|max:255',
    //         'created_by_alias' => 'required|string|max:255',
    //         'synopsis'         => 'required|string',
    //         'content'          => 'required|string',
    //         'category'         => 'required|integer',
    //         'tags'             => 'nullable|string',
    //         'status'           => 'required|integer',
    //         'published_at'     => 'nullable|date',
    //         'meta_title'       => 'nullable|string|max:255',
    //         'meta_keywords'    => 'nullable|string|max:255',
    //         'meta_description' => 'nullable|string|max:255',
    //         'intro_image'      => 'nullable|image'
    //     ]);
    //     if ($request->hasFile('intro_image')) {
    //         $file = $request->file('intro_image');
    //         $filename = time() . '_' . $file->getClientOriginalName();
    //         $file->move(public_path('uploads/news'), $filename);
    //         $intro_image = 'uploads/news/' . $filename;
    //     } else {
    //         $intro_image = null;
    //     }

    //     DB::table('myitr_news')->insert([
    //         'news_title'       => $request->news_title,
    //         'slug'             => $request->slug,
    //         'news_heading'     => $request->news_heading,
    //         'created_by_alias' => $request->created_by_alias,
    //         'synopsis'         => $request->synopsis,
    //         'content'          => $request->content,
    //         'category'         => $request->category,
    //         'tags'             => $request->tags,
    //         'status'           => $request->status,
    //         'published_at'     => $request->published_at,

    //         'intro_image'      => $intro_image,

    //         'meta_title'       => $request->meta_title,
    //         'meta_keywords'    => $request->meta_keywords,
    //         'meta_description' => $request->meta_description,

    //         'created_at'       => now(),
    //         'updated_at'       => now(),
    //     ]);

    //     return redirect()->route('myitr_news.index')
    //         ->with('success', 'News created successfully!');
    // }

    public function store(Request $request)
{
    $request->validate([
        'news_title'       => 'required|string|max:255',
        'slug'             => 'nullable|string|max:255',
        'news_heading'     => 'required|string|max:255',
        'created_by_alias' => 'required|string|max:255',
        'synopsis'         => 'required|string',
        'content'          => 'required|string',
        'category'         => 'required|integer',
        'type'             => 'required|in:news,article', // 👈 added
        'tags'             => 'nullable|string',
        'status'           => 'required|integer',
        'published_at'     => 'nullable|date',
        'meta_title'       => 'nullable|string|max:255',
        'meta_keywords'    => 'nullable|string|max:255',
        'meta_description' => 'nullable|string|max:255',
        'intro_image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    if ($request->hasFile('intro_image')) {
        $file = $request->file('intro_image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/news'), $filename);
        $intro_image = 'uploads/news/'.$filename;
    } else {
        $intro_image = null;
    }

    DB::table('myitr_news')->insert([
        'news_title'       => $request->news_title,
        'slug'             => $request->slug,
        'news_heading'     => $request->news_heading,
        'created_by_alias' => $request->created_by_alias,
        'synopsis'         => $request->synopsis,
        'content'          => $request->content,
        'category'         => $request->category,
        'type'             => $request->type,
        'tags'             => $request->tags,
        'status'           => $request->status,
        'published_at'     => $request->published_at,
        'intro_image'      => $intro_image,
        'meta_title'       => $request->meta_title,
        'meta_keywords'    => $request->meta_keywords,
        'meta_description' => $request->meta_description,
        'created_at'       => now(),
        'updated_at'       => now(),
    ]);

    return redirect()->route('myitr_news.index')
        ->with('success', 'News created successfully!');
}


    public function edit($id)
    {
        $id = Crypt::decryptString($id);

        $news = DB::table('myitr_news')->where('id', $id)->first();

        return view('apno_ka_news.news.edit', compact('news'));
    }

    // public function update(Request $request, $id)
    // {
    //     $id = Crypt::decryptString($id);

    //     $request->validate([
    //         'news_title'       => 'required|string|max:255',
    //         'slug'             => 'nullable|string|max:255',
    //         'news_heading'     => 'required|string|max:255',
    //         'created_by_alias' => 'required|string|max:255',
    //         'synopsis'         => 'required|string',
    //         'content'          => 'required|string',
    //         'category'         => 'required|integer',
    //         'tags'             => 'nullable|string',
    //         'status'           => 'required|integer',
    //         'published_at'     => 'nullable|date',
    //         'meta_title'       => 'nullable|string|max:255',
    //         'meta_keywords'    => 'nullable|string|max:255',
    //         'meta_description' => 'nullable|string|max:255',
    //         'intro_image'      => 'nullable|image',
    //     ]);

    //     $currentImage = DB::table('myitr_news')->where('id', $id)->value('intro_image');
    //     if ($request->hasFile('intro_image')) {
    //         $file = $request->file('intro_image');
    //         $filename = time() . '_' . $file->getClientOriginalName();
    //         $file->move(public_path('uploads/news'), $filename);
    //         $intro_image = 'uploads/news/' . $filename;
    //     } else {
    //         $intro_image = $currentImage;
    //     }

    //     DB::table('myitr_news')->where('id', $id)->update([
    //         'news_title'       => $request->news_title,
    //         'slug'             => $request->slug,
    //         'news_heading'     => $request->news_heading,
    //         'created_by_alias' => $request->created_by_alias,
    //         'synopsis'         => $request->synopsis,
    //         'content'          => $request->content,
    //         'category'         => $request->category,
    //         'tags'             => $request->tags,
    //         'status'           => $request->status,
    //         'published_at'     => $request->published_at,

    //         'intro_image'      => $intro_image,

    //         'meta_title'       => $request->meta_title,
    //         'meta_keywords'    => $request->meta_keywords,
    //         'meta_description' => $request->meta_description,

    //         'updated_at'       => now(),
    //     ]);

    //     return redirect()->route('myitr_news.index')
    //         ->with('success', 'News updated successfully!');
    // }

    public function update(Request $request, $id)
{
    $id = Crypt::decryptString($id);

    $request->validate([
        'news_title'       => 'required|string|max:255',
        'slug'             => 'nullable|string|max:255',
        'news_heading'     => 'required|string|max:255',
        'created_by_alias' => 'required|string|max:255',
        'synopsis'         => 'required|string',
        'content'          => 'required|string',
        'category'         => 'required|integer',
        'type'             => 'required|in:news,article',
        'tags'             => 'nullable|string',
        'status'           => 'required|integer',
        'published_at'     => 'nullable|date',
        'meta_title'       => 'nullable|string|max:255',
        'meta_keywords'    => 'nullable|string|max:255',
        'meta_description' => 'nullable|string|max:255',
        'intro_image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $currentImage = DB::table('myitr_news')->where('id', $id)->value('intro_image');

    if ($request->hasFile('intro_image')) {
        $file = $request->file('intro_image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/news'), $filename);
        $intro_image = 'uploads/news/'.$filename;
    } else {
        $intro_image = $currentImage;
    }

    DB::table('myitr_news')->where('id', $id)->update([
        'news_title'       => $request->news_title,
        'slug'             => $request->slug,
        'news_heading'     => $request->news_heading,
        'created_by_alias' => $request->created_by_alias,
        'synopsis'         => $request->synopsis,
        'content'          => $request->content,
        'category'         => $request->category,
        'type'             => $request->type,
        'tags'             => $request->tags,
        'status'           => $request->status,
        'published_at'     => $request->published_at,
        'intro_image'      => $intro_image,
        'meta_title'       => $request->meta_title,
        'meta_keywords'    => $request->meta_keywords,
        'meta_description' => $request->meta_description,
        'updated_at'       => now(),
    ]);

    return redirect()->route('myitr_news.index')
        ->with('success', 'News updated successfully!');
}


    public function destroy($id)
    {
        $id = Crypt::decryptString($id);

        DB::table('myitr_news')->where('id', $id)->delete();

        return back()->with('success', 'News deleted successfully!');
    }
}
