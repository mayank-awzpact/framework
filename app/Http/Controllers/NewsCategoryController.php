<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class NewsCategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $categories = DB::table('news_categories')
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('apno_ka_news.news_categories.index', compact('categories'));
    }

    public function tags_form()
    {
        return view('apno_ka_news.news_categories.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required',
            'status' => 'required'
        ]);

        DB::table('news_categories')->insert([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => $request->status,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->route('news_categories.index')->with('success', 'Category created successfully!');
    }

    public function edit($id)
    {
        $id = Crypt::decryptString($id);

        $category = DB::table('news_categories')->where('id', $id)->first();

        return view('apno_ka_news.news_categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $id = Crypt::decryptString($id);

        DB::table('news_categories')->where('id', $id)->update([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => $request->status,
            'updated_at'  => now(),
        ]);

        return redirect()->route('news_categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        $id = Crypt::decryptString($id);

        DB::table('news_categories')->where('id', $id)->delete();

        return back()->with('success', 'Category deleted successfully!');
    }
}
