<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');

        $books = Book::query()
            ->with('category')
            ->when($search, function ($query) use ($search) {
                return $query->where('book_name', 'like', "%{$search}%");
            })
            ->paginate(10);

        return Inertia::render('Books/Index', [
            'books' => $books,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return Inertia::render('Books/Create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_name' => 'required|string|min:3|max:100',
            'book_author_name' => 'required|string|min:3|max:100',
            'book_price' => 'required|numeric|min:0',
            'book_stock' => 'required|integer|min:0',
            'book_status' => 'boolean',
            'category_id' => 'required|exists:categories,id_category',
            'barcode' => 'nullable|string|max:13|unique:books',
        ]);

        $book = Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Libro creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load('category');

        return Inertia::render('Books/Show', [
            'book' => $book,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();

        return Inertia::render('Books/Edit', [
            'book' => $book,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'book_name' => 'required|string|min:3|max:100',
            'book_author_name' => 'required|string|min:3|max:100',
            'book_price' => 'required|numeric|min:0',
            'book_stock' => 'required|integer|min:0',
            'book_status' => 'boolean',
            'category_id' => 'required|exists:categories,id_category',
            'barcode' => 'nullable|string|max:13|unique:books,barcode,' . $book->id_book . ',id_book',
        ]);

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Libro actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Libro eliminado exitosamente');
    }
}
