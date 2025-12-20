<?php

namespace App\Http\Controllers;

use PDF;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();
        
        if ($request->filled('nama')) {
            $query->where('nama', 'LIKE', '%' . $request->nama . '%');
        }

        if ($request->filled('kode')) {
            $query->where('kode', $request->kode );
        }

        $categories = $query->get();
        return view('categories.index', compact('categories'));
    }

    public function show($id)
    {
        $category = Category::with('item')->findOrFail($id);
        return view('categories.show', compact('category'));
    }

    public function printPDF($id)
    {
        $category = Category::with('item')->findOrFail($id);
        $pdf = PDF::loadView('categories.pdf', compact('category'));
        return $pdf->download('category_'.$category->kode.'.pdf');
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:50|unique:categories,kode',
        ]);

        Category::create([
            'nama' => $request->nama,
            'kode' => $request->kode,
        ]);

        return redirect('categories')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:50|unique:categories,kode,'.$id,
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'nama' => $request->nama,
            'kode' => $request->kode,
        ]);

        return redirect('categories')->with('success', 'Category updated successfully.');
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('categories')->with('success', 'Category deleted successfully.');
    }   
}
