<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class CircularController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('circulars as c')
            ->leftJoin('news_categories as nc', 'c.category', '=', 'nc.id')
            ->select(
                'c.*',
                'nc.name as category_name'
            );

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('c.circular_title', 'like', '%' . $request->search . '%')
                ->orWhere('c.circular_heading', 'like', '%' . $request->search . '%')
                ->orWhere('nc.name', 'like', '%' . $request->search . '%');
            });
        }

        $circulars = $query
            ->orderBy('c.created_at', 'desc')
            ->paginate(10);

        return view('circular.index', compact('circulars'));
    }


    public function create()
    {
       $categories = DB::table('news_categories')
            ->select('name','id')
            ->whereIn('name', ['RBI', 'GST', 'Income Tax'])
            ->orderBy('name', 'ASC')
            ->get();

        return view('circular.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category'           => 'required|string',
            'circular_title'     => 'required|string|max:255',
            'circular_date'      => 'required|date',
            'circular_heading'   => 'nullable|string|max:255',
            'description'        => 'required|string',
            'tags'               => 'nullable|string',
            'pdf_file'           => 'required|mimes:pdf|max:5120',
            'status'             => 'required|boolean',
        ]);

        $pdfPath = $request->file('pdf_file')->store('circulars_pdf', 'public');

        DB::table('circulars')->insert([
            'category'         => $request->category,
            'circular_title'   => $request->circular_title,
            'circular_date'    => $request->circular_date,
            'circular_heading' => $request->circular_heading,
            'description'      => $request->description,
            'tags'             => $request->tags,
            'pdf_file'         => $pdfPath,
            'status'           => $request->status,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return redirect()->route('circular.index')
            ->with('success', 'Circular added successfully!');
    }

    public function edit($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);

        $circular = DB::table('circulars')->where('id', $id)->first();
        if (!$circular) {
            return redirect()->route('circular.index')
                ->with('error', 'Circular not found!');
        }

        $categories = DB::table('news_categories')
            ->select('name','id')
            ->whereIn('name', ['RBI', 'GST', 'Income Tax'])
            ->orderBy('name', 'ASC')
            ->get();

        return view('circular.edit', compact('circular', 'categories'));
    }


    public function update(Request $request, $encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);

        $circular = DB::table('circulars')->where('id', $id)->first();
        if (!$circular) {
            return redirect()->route('circular.index')
                ->with('error', 'Circular not found!');
        }

        $request->validate([
            'category'           => 'required|string',
            'circular_title'     => 'required|string|max:255',
            'circular_date'      => 'required|date',
            'circular_heading'   => 'nullable|string|max:255',
            'description'        => 'required|string',
            'tags'               => 'nullable|string',
            'pdf_file'           => 'nullable|mimes:pdf|max:5120',
            'status'             => 'required|boolean',
        ]);

        $pdfPath = $request->file('pdf_file')
            ? $request->file('pdf_file')->store('circulars_pdf', 'public')
            : $circular->pdf_file;

        DB::table('circulars')->where('id', $id)->update([
            'category'         => $request->category,
            'circular_title'   => $request->circular_title,
            'circular_date'    => $request->circular_date,
            'circular_heading' => $request->circular_heading,
            'description'      => $request->description,
            'tags'             => $request->tags,
            'pdf_file'         => $pdfPath,
            'status'           => $request->status,
            'updated_at'       => now(),
        ]);

        return redirect()->route('circular.index')
            ->with('success', 'Circular updated successfully!');
    }
}
