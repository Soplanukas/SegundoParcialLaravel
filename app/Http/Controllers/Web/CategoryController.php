<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');

        $categories = Category::query()
            ->when($search, function ($query) use ($search) {
                return $query->where('category_name', 'like', "%{$search}%");
            })
            ->withCount('books') 
            ->paginate(10);

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Categories/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|min:3|max:100',
            'category_description' => 'nullable|string|max:500',
            'priority' => 'nullable|integer|min:1|max:100',
            'category_status' => 'boolean',
        ]);

        $category = Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoría creada exitosamente');
    }

    /**
     * Display the specified resource with related books.
     */
    public function show(Category $category)
    {
        $category->load('books');

        return Inertia::render('Categories/Show', [
            'category' => $category,
            'books' => $category->books,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return Inertia::render('Categories/Edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|min:3|max:100',
            'category_description' => 'nullable|string|max:500',
            'priority' => 'nullable|integer|min:1|max:100',
            'category_status' => 'boolean',
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoría actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoría eliminada exitosamente');
    }
}
