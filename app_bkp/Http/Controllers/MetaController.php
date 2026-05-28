<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class MetaController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('apnokaca_meta as m')
        ->leftJoin('apnokaca_categories as c', 'm.category_id', '=', 'c.id')
        ->select('m.*', 'c.name as category_name')
        ->where('m.is_deleted', 0);

        if ($request->has('search')) {
            $query->where('m.meta_title', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('m.meta_tags', 'LIKE', '%' . $request->search . '%');
        }

        $metas = $query->orderBy('m.created_at', 'desc')->paginate(10);
        // dd($metas);
        return view('meta.index', compact('metas'));
    }

    public function meta_form()
    {
        $category = DB::table('apnokaca_categories')->get();
        return view('meta.form', compact('category'));
    }

    public function edit($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);
        $meta = DB::table('apnokaca_meta')->where('id', $id)->first();

        if (!$meta) {
            return redirect()->route('meta.index')->with('error', 'Meta record not found!');
        }

        $category = DB::table('apnokaca_categories')->get();
        return view('meta.edit', compact('meta', 'category'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|integer',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:500',
            'meta_tags' => 'nullable|string|max:10000',
        ]);

        DB::table('apnokaca_meta')->insert([
            'category_id' => $request->category_id,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_tags' => $request->meta_tags,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('meta.index')->with('success', 'Meta record created successfully!');
    }

    public function update(Request $request, $encryptedId)
    {
        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return redirect()->route('meta.index')->with('error', 'Invalid ID provided.');
        }

        $meta = DB::table('apnokaca_meta')->where('id', $id)->first();
        if (!$meta) {
            return redirect()->route('meta.index')->with('error', 'Meta record not found.');
        }

        $request->validate([
            'category_id' => 'required|integer',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:500',
            'meta_tags' => 'nullable|string|max:10000',
        ]);

        DB::table('apnokaca_meta')->where('id', $id)->update([
            'category_id' => $request->category_id,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_tags' => $request->meta_tags,
            'updated_at' => now(),
        ]);

        return redirect()->route('meta.index')->with('success', 'Meta record updated successfully!');
    }

    public function destroy($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);
        $meta = DB::table('apnokaca_meta')->where('id', $id)->first();

        if (!$meta) {
            return redirect()->route('meta.index')->with('error', 'Meta record not found.');
        }

        DB::table('apnokaca_meta')->where('id', $id)->update(['is_deleted' => 1]);
        return redirect()->route('meta.index')->with('success', 'Meta record moved to trash successfully!');
    }

    public function view_trash(Request $request)
    {
        $query = DB::table('apnokaca_meta')
        ->leftJoin('apnokaca_categories as c', 'apnokaca_meta.category_id', '=', 'c.id')
        ->select('apnokaca_meta.*', 'c.name as category_name')
        ->where('apnokaca_meta.is_deleted', 1);

        if ($request->has('search')) {
            $query->where('apnokaca_meta.meta_title', 'LIKE', '%' . $request->search . '%');
        }

        $metas = $query->orderBy('apnokaca_meta.updated_at', 'desc')->paginate(10);
        return view('meta.trash', compact('metas'));
    }

    public function restore($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);
        $meta = DB::table('apnokaca_meta')->where('id', $id)->first();

        if (!$meta) {
            return redirect()->route('meta.index')->with('error', 'Meta record not found.');
        }

        DB::table('apnokaca_meta')->where('id', $id)->update(['is_deleted' => 0]);
        return redirect()->route('meta.index')->with('success', 'Meta record restored successfully!');
    }
}
