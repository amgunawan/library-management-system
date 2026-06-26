<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $categories = Category::has('books')
            ->orderBy('name', 'asc')
            ->get();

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
            $books->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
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

        // Sort
        switch ($request->sort) {
            case 'za':
                $books->orderBy('title', 'desc');
                break;
            case 'newest':
                $books->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $books->orderBy('created_at', 'asc');
                break;
            default:
                $books->orderBy('title', 'asc');
                break;
        }

        $books = $books->paginate(12)->withQueryString();

        $favoriteBookIds = $user
            ? $user->favoriteBooks()->pluck('books.id')->toArray()
            : [];

        return view('home', compact(
            'user',
            'categories',
            'books',
            'favoriteBookIds'
        ));
    }
}
