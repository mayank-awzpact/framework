<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class BudgetController extends Controller
{

    public function index(Request $request)
    {
        $query = DB::table('budget_2026');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('heading', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $budgets = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('budget.index', compact('budgets'));
    }

    // public function budget()
    // {
    //     $budgets = DB::table('budget_2026')
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     return view('budget.budget', compact('budgets'));
    // }

            public function budget()
        {
            $budgets = DB::table('budget_2026')
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->paginate(4);

            return view('budget.budget', compact('budgets'));
        }
        public function show_budget($slug)
    {
        $budget = DB::table('budget_2026')
            ->where('slug', $slug)
            ->where('status', 1)
            ->first();

        if (!$budget) {
            abort(404);
        }

        return view('budget.budget_show', compact('budget'));
    }

    public function create()
    {
        return view('budget.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'heading'     => 'required|string|max:255',
            'description' => 'required|string',
            'pdf'         => 'nullable|mimes:pdf|max:5120',
            'status'      => 'required|boolean',
        ]);

        $pdfPath = $request->file('pdf')
            ? $request->file('pdf')->store('budget_pdf', 'public')
            : null;

        DB::table('budget_2026')->insert([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'heading'     => $request->heading,
            'description' => $request->description,
            'pdf'         => $pdfPath,
            'status'      => $request->status,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->route('budget.index')
            ->with('success', 'Budget added successfully!');
    }

    public function edit($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);

        $budget = DB::table('budget_2026')->where('id', $id)->first();

        if (!$budget) {
            return redirect()->route('budget.index')
                ->with('error', 'Budget not found!');
        }

        return view('budget.edit', compact('budget'));
    }

    public function update(Request $request, $encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);

        $budget = DB::table('budget_2026')->where('id', $id)->first();

        if (!$budget) {
            return redirect()->route('budget.index')
                ->with('error', 'Budget not found!');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'heading'     => 'required|string|max:255',
            'description' => 'required|string',
            'pdf'         => 'nullable|mimes:pdf|max:5120',
            'status'      => 'required|boolean',
        ]);

        $pdfPath = $request->file('pdf')
            ? $request->file('pdf')->store('budget_pdf', 'public')
            : $budget->pdf;

        DB::table('budget_2026')->where('id', $id)->update([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'heading'     => $request->heading,
            'description' => $request->description,
            'pdf'         => $pdfPath,
            'status'      => $request->status,
            'updated_at'  => now(),
        ]);

        return redirect()->route('budget.index')
            ->with('success', 'Budget updated successfully!');
    }
}
