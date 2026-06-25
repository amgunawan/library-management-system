<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminBookController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name', 'asc')->get();

        $books = Book::with('category');

        // Search
        if ($request->filled('search')) {
            $books->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }

        // Category
        if ($request->filled('category')) {
            $books->where('category_id', $request->category);
        }

        $books = $books
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('admin.book-management', compact('books', 'categories'));
    }

    public function editBook(Book $book)
    {
        $categories = Category::orderBy('name', 'asc')->get();

        return view('admin.edit-book-details', compact(
            'book',
            'categories'
        ));
    }

    public function updateBook(Request $request, Book $book)
    {
        $request->validate([
            'isbn' => 'nullable|string|max:255',
            'published_year' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'total_stock' => 'required|integer|min:1',
            'available_stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        // Update field
        $book->isbn = $request->isbn;
        $book->published_year = $request->published_year;
        $book->title = $request->title;
        $book->author = $request->author;
        $book->publisher = $request->publisher;
        $book->description = $request->description;
        $book->total_stock = $request->total_stock;
        $book->available_stock = $request->available_stock;

        // Upload cover
        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                $oldFile = public_path('books/' . $book->cover_image);

                if (File::exists($oldFile)) {
                    File::delete($oldFile);
                }
            }

            $file = $request->file('cover_image');
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = $book->id . '.' . $extension;
            $file->move(public_path('books'), $filename);
            $book->cover_image = $filename;
        }

        $book->save();

        return redirect()
            ->route('admin.book-management')
            ->with('success', 'Book updated successfully.');
    }

    public function deleteBook(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('admin.book-management')
            ->with('success', 'Book deleted successfully.');
    }
}
