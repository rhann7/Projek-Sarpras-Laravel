<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    private function getCategoriesQuery(Request $request)
    {
        $query = Category::query();

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        return $query;
    }

    public function index(Request $request)
    {
        $categories = $this->getCategoriesQuery($request)->get();

        return $this->jsonOrView(
            ['data' => $categories], 'categories.index',
            compact('categories')
        );
    }

    public function show(Category $category)
    {
        return response()->json(['data' => $category]);
    }

    public function create()
    {
        return view('categories.create');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:255']);

        $category = Category::create($validated);

        $this->logActivity(
            Auth::id(),
            'Pembuatan', 
            'Category', 
            $category->id, 
            "Pembuatan kategori {$category->name} oleh admin."
        );
        
        return $this->jsonOrView(
            ['data' => $category, 'message' => 'Kategori berhasil dibuat.'],
            redirect()->route('categories.index')
        );
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate(['name' => 'required|string|max:255|unique:categories,name']);

        $category->update($validated);

        $this->logActivity(
            Auth::id(),
            'Pembaruan',
            'Category',
            $category->id,
            "Pengeditan kategori {$category->name} oleh admin."
        );

        return $this->jsonOrView(
            ['data' => $category, 'message' => 'Kategori berhasil diperbarui.'],
            redirect()->route('categories.index')
        );
    }

    public function destroy(Category $category)
    {
        $categoryName = $category->name;
        $categoryId = $category->id;
        $category->delete();

        $this->logActivity(
            Auth::id(),
            'Penghapusan',
            'Category',
            $categoryId,
            "Penghapusan kategori {$categoryName} oleh admin."
        );

        return $this->jsonOrView(
            ['data' => $category, 'message' => 'Kategori berhasil dihapus.'],
            redirect()->route('categories.index')
        );
    }
}