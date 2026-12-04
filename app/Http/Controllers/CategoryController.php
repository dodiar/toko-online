<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', ['categories' => Category::with('parent')->latest()->paginate(20)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100', 'parent_id' => 'nullable|exists:categories,id']);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(6));
        Category::create($data);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate(['name' => 'required|string|max:100']);
        $category->update($data);

        return redirect()->route('category.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists() || $category->children()->exists()) {
            return back()->withErrors(['category' => 'Pindahkan produk dan subkategori sebelum menghapus kategori.']);
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
