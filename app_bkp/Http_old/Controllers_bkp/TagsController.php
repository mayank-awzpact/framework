<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class TagsController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('apnokaca_tags');

        if ($request->has('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $tags = $query->orderBy('updated_at', 'desc')->paginate(10);

        $tags->getCollection()->transform(function ($tag) {
            return (object) [
                'id' => $tag->id,
                'encrypted_id' => Crypt::encryptString($tag->id),
                'name' => $tag->name,
                'description' => $tag->description,
                'status' => $tag->status,
                'updated_at' => $tag->updated_at,
            ];
        });

        return view('tags.index', compact('tags'));
    }

    public function tags_form()
    {
        return view('tags.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:apnokaca_tags,name',
            'description' => 'nullable|string',
            'status' => 'required|string|in:active,inactive',
        ]);

        DB::table('apnokaca_tags')->insert([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('tag.index')->with('success', 'Tag created successfully!');
    }

    public function edit($encrypted_id)
    {
        try {
            $id = Crypt::decryptString($encrypted_id);
            $tag = DB::table('apnokaca_tags')->where('id', $id)->first();

            if (!$tag) {
                return redirect()->route('tag.index')->with('error', 'Tag not found!');
            }

            return view('tags.edit', compact('tag', 'encrypted_id'));
        } catch (\Exception $e) {
            return redirect()->route('tag.index')->with('error', 'Invalid tag ID!');
        }
    }

    public function update(Request $request, $encrypted_id)
    {
        try {
            $id = Crypt::decryptString($encrypted_id);

            $request->validate([
                'name' => 'required|string|max:255|unique:apnokaca_tags,name,' . $id,
                'description' => 'nullable|string',
                'status' => 'required|string|in:active,inactive',
            ]);

            $updated = DB::table('apnokaca_tags')->where('id', $id)->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description,
                'status' => $request->status,
                'updated_at' => now(),
            ]);

            return redirect()->route('tag.index')->with('success', $updated ? 'Tag updated successfully!' : 'No changes were made.');
        } catch (\Exception $e) {
            return redirect()->route('tag.index')->with('error', 'Invalid tag ID!');
        }
    }

    public function destroy($encrypted_id)
    {
        try {
            $id = Crypt::decryptString($encrypted_id);
            $tag = DB::table('apnokaca_tags')->where('id', $id)->first();

            if (!$tag) {
                return redirect()->route('tag.index')->with('error', 'Tag not found!');
            }

            DB::table('apnokaca_tags')->where('id', $id)->delete();

            return redirect()->route('tag.index')->with('error', 'Tag deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('tag.index')->with('error', 'Invalid tag ID!');
        }
    }
}
