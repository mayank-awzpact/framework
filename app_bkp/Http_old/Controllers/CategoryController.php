<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;
use Illuminate\Support\Str;



class CategoryController extends Controller
{

    public function index(Request $request)
{
    $query = DB::table('apnokaca_categories');

    if ($request->has('search')) {
        $query->where('name', 'LIKE', '%' . $request->search . '%');
    }

    $categories = $query->orderBy('created_at', 'desc')->paginate(10);

    $categories->getCollection()->transform(function ($category) {
        $category->created_at = Carbon::parse($category->created_at);
        $category->updated_at = Carbon::parse($category->updated_at);
        return $category;
    });

    return view('category.index', compact('categories'));
}



    public function category_form()
    {
        return view('category.form');
    }

    public function edit($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);
        $category = DB::table('apnokaca_categories')->where('id', $id)->first();

        if (!$category) {
            return redirect()->route('category.index')->with('error', 'Category not found.');
        }

        return view('category.edit', compact('category'));
    }


public function destroy($encryptedId)
{
    try {
        $id = Crypt::decryptString($encryptedId);
        DB::table('apnokaca_categories')->where('id', $id)->delete();

        return redirect()->route('category.index')->with('error', 'Category deleted successfully!');
    } catch (\Exception $e) {
        return redirect()->route('category.index')->with('error', 'Invalid category ID!');
    }
}


public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:apnokaca_categories,name',
        'slug' => 'nullable|string|max:255|unique:apnokaca_categories,slug',
        'description' => 'nullable|string',
        'image' => 'nullable|string', // LFM returns a URL, no need for image validation
        'status' => 'required|string|in:active,inactive',
    ]);

    $slug = $request->slug ?? Str::slug($request->name);

    DB::table('apnokaca_categories')->insert([
        'name' => $request->name,
        'slug' => $slug,
        'description' => $request->description,
        'image' => $request->image,
        'status' => $request->status,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('category.index')->with('success', 'Category created successfully!');
}


public function update(Request $request, $encryptedId)
{
    $id = Crypt::decryptString($encryptedId);

    $request->validate([
        'name' => 'required|string|max:255|unique:apnokaca_categories,name,' . $id,
        'slug' => 'nullable|string|max:255|unique:apnokaca_categories,slug,' . $id,
        'description' => 'nullable|string',
        'image' => 'nullable|string',
        'status' => 'required|string|in:active,inactive',
    ]);

    $slug = $request->slug ?? Str::slug($request->name);

    DB::table('apnokaca_categories')->where('id', $id)->update([
        'name' => $request->name,
        'slug' => $slug,
        'description' => $request->description,
        'image' => $request->image,
        'status' => $request->status,
        'updated_at' => now(),
    ]);

    return redirect()->route('category.index')->with('success', 'Category updated successfully!');
}


}
