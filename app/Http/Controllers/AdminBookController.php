<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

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

        // Status
        if ($request->filled('status')) {
            if ($request->status == 'available') {
                $books->where('available_stock', '>', 1);
            } elseif ($request->status == 'limited') {
                $books->where('available_stock', 1);
            } elseif ($request->status == 'out_of_stock') {
                $books->where('available_stock', 0);
            }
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
            'isbn' => 'required|string|max:255',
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
        $hasActiveLoan = DB::table('loans')
            ->where('book_id', $book->id)
            ->whereIn('status', ['borrowed', 'late'])
            ->exists();

        if ($hasActiveLoan) {
            return redirect()
                ->route('admin.book-management')
                ->with('error', 'This book cannot be deleted because it is currently being borrowed.');
        }

        $book->delete();

        return redirect()
            ->route('admin.book-management')
            ->with('success', 'Book deleted successfully.');
    }

    public function addBook()
    {
        $categories = Category::orderBy('name', 'asc')->get();

        return view('admin.add-new-book', compact('categories'));
    }

    public function saveBook(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'required|string|max:255',
            'published_year' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'category' => 'required|exists:categories,id',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'total_stock' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $book = Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'category_id' => $validated['category'],
            'isbn' => $validated['isbn'],
            'publisher' => $validated['publisher'],
            'published_year' => $validated['published_year'],
            'description' => $validated['description'],
            'total_stock' => $validated['total_stock'],
            'available_stock' => $validated['total_stock'],
        ]);

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = $book->id . '.' . $extension;

            $file->move(public_path('books'), $filename);

            $book->cover_image = $filename;
            $book->save();
        }

        return redirect()
            ->route('admin.book-management')
            ->with('success', 'Book added successfully.');
    }

    public function manageCategory()
    {
        $categories = Category::withCount('books')
            ->orderBy('name')
            ->paginate(10);

        $totalGenres = $categories->count();

        return view('admin.manage-category', compact('categories', 'totalGenres'));
    }

    public function addCategory(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'category' => 'required|string|max:255',
            ],
            [
                'category.required' => 'The genre field is required.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $name = $request->category;
        $slug = Str::slug($name);

        $category = Category::withTrashed()
            ->where('slug', $slug)
            ->first();

        if ($category) {
            if ($category->trashed()) {
                $category->restore();
            }

            return redirect()
                ->route('admin.manage-genres')
                ->with('success', 'Genre added successfully.');
        }

        DB::table('categories')->insert([
            'name' => $name,
            'slug' => $slug,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.manage-genres')
            ->with('success', 'Genre added successfully.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'category' => 'required|string|max:255',
        ]);

        $category->update([
            'name' => $request->category,
            'slug' => Str::slug($request->category),
        ]);

        return back()->with('success', 'Genre updated successfully.');
    }

    public function deleteCategory(Category $category)
    {
        $hasBooks = DB::table('books')
            ->where('category_id', $category->id)
            ->whereNull('deleted_at')
            ->exists();

        if ($hasBooks) {
            return redirect()
                ->route('admin.manage-genres')
                ->with('error', 'This genre cannot be deleted because it is currently assigned to one or more books.');
        }

        $category->delete();

        return redirect()
            ->route('admin.manage-genres')
            ->with('success', 'Genre deleted successfully.');
    }
}
