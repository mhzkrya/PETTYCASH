<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('company')
            ->latest()
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();

        return view('categories.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'name' => 'required',
            'type' => 'required',
        ]);

        Category::create($request->all());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category berhasil ditambahkan');
    }
    public function edit(Category $category)
{
    $companies = Company::orderBy('name')->get();

    return view('categories.edit', compact(
        'category',
        'companies'
    ));
}

public function update(Request $request, Category $category)
{
    $request->validate([
        'company_id' => 'required',
        'name' => 'required',
        'type' => 'required',
    ]);

    $category->update($request->all());

    return redirect()
        ->route('categories.index')
        ->with('success', 'Category berhasil diupdate');
}

public function destroy(Category $category)
{
    $category->delete();

    return redirect()
        ->route('categories.index')
        ->with('success', 'Category berhasil dihapus');
}

}