<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Language;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::with(['category','language']);

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->language) {
            $query->where('language_id', $request->language);
        }

        $books = $query->latest()->get();

        $categories = Category::all();
        $languages = Language::all();

        return view('books.index', compact('books','categories','languages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $languages = Language::all();

        return view('books.create', compact('categories','languages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'description' => 'required|string|max:1000',
            'description_short' => 'nullable|string|max:200',
            'author_name' => 'required|string|min:3|max:150',
            'publisher_name' => 'nullable|string|max:150',
            'pages_count' => 'nullable|integer|min:1',
            'publish_date' => 'nullable|date',

            'category_id' => 'required|exists:categories,id',
            'language_id' => 'required|exists:languages,id',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10000',
        ]);


        $data = $request->all();

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time().'_'.$file->getClientOriginalName();
            $data['thumbnail'] = $file->storeAs('thumbnails', $filename, 'public');
        }

        if ($request->hasFile('pdf')) {
            $file = $request->file('pdf');
            $filename = time().'_'.$file->getClientOriginalName();
            $data['pdf'] = $file->storeAs('pdf', $filename, 'public');
        }

        Book::create($data);

        return redirect()->route('books.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        $languages = Language::all();

        return view('books.edit', compact('book','categories','languages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'description' => 'required|string|max:1000',
            'description_short' => 'nullable|string|max:200',
            'author_name' => 'required|string|min:3|max:150',
            'publisher_name' => 'nullable|string|max:150',
            'pages_count' => 'nullable|integer|min:1',
            'publish_date' => 'nullable|date',

            'category_id' => 'required|exists:categories,id',
            'language_id' => 'required|exists:languages,id',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10000',
        ]);

        $data = $request->all();

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time().'_'.$file->getClientOriginalName();
            $data['thumbnail'] = $file->storeAs('thumbnails', $filename, 'public');
        }

        if ($request->hasFile('pdf')) {
            $file = $request->file('pdf');
            $filename = time().'_'.$file->getClientOriginalName();
            $data['pdf'] = $file->storeAs('pdf', $filename, 'public');
        }

        $book->update($data);

        return redirect()->route('books.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return back();
    }

    public function booksByCategory(Category $category)
    {
        $books = Book::with(['category', 'language'])
            ->where('category_id', $category->id)
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'count' => $books->count(),
            'data' => $books
        ]);
    }
}
